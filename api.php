<?php
declare(strict_types=1);

require __DIR__ . '/db.php';   // provides $pdo and json_out()

header('Cache-Control: no-store');

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Strict',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

const SESSION_IDLE_SECONDS = 1800;   // sign admins out after 30 minutes of inactivity
const LOCATION_STATUSES    = ['open', 'closed', 'maintenance', 'inactive', 'unknown'];
const CROWD_LEVELS         = ['quiet', 'moderate', 'crowded'];
const REPORT_TYPES         = ['wrong_coordinates', 'outdated_hours', 'missing_facility', 'blocked_path', 'other'];
const NOTICE_TYPES         = ['info', 'closure', 'warning'];

/* ------------------------------------------------------------------ helpers */

function input(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

/** Writes must be JSON. A plain HTML form cannot send this, which blocks simple cross-site posts. */
function require_json(): void
{
    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') === false) {
        json_out(['message' => 'Content-Type must be application/json.'], 415);
    }
}

function current_user(): ?array
{
    if (empty($_SESSION['user'])) {
        return null;
    }
    if (time() - (int)($_SESSION['last_seen'] ?? 0) > SESSION_IDLE_SECONDS) {
        $_SESSION = [];
        session_destroy();
        return null;
    }
    $_SESSION['last_seen'] = time();
    return $_SESSION['user'];
}

function require_login(array $roles = ['admin', 'editor']): array
{
    $user = current_user();
    if ($user === null) {
        json_out(['message' => 'Please sign in.'], 401);
    }
    if (!in_array($user['role'], $roles, true)) {
        json_out(['message' => 'You do not have permission to do that.'], 403);
    }
    return $user;
}

function audit(PDO $pdo, int $userId, string $action, string $table, ?int $recordId, string $details = ''): void
{
    $q = $pdo->prepare('INSERT INTO audit_log (user_id, action, table_name, record_id, details) VALUES (?,?,?,?,?)');
    $q->execute([$userId, $action, $table, $recordId, mb_substr($details, 0, 255)]);
}

/** Optional text field: trimmed, NULL when empty, rejected when too long. */
function opt(array $d, string $key, int $max): ?string
{
    $v = trim((string)($d[$key] ?? ''));
    if ($v === '') {
        return null;
    }
    if (mb_strlen($v) > $max) {
        json_out(['message' => "{$key} is too long (max {$max} characters)."], 422);
    }
    return $v;
}

/** True when the id belongs to a location that is visible on the public map. */
function public_location(PDO $pdo, int $id): bool
{
    $q = $pdo->prepare("SELECT 1 FROM campus_locations WHERE id = ? AND status <> 'inactive'");
    $q->execute([$id]);
    return (bool)$q->fetchColumn();
}

/** Validate and normalise a location payload. Sends a 422/409 response and stops on bad input. */
function clean_location(PDO $pdo, array $d, int $ignoreId = 0): array
{
    $name = trim((string)($d['location_name'] ?? ''));
    $lat  = filter_var($d['latitude']  ?? null, FILTER_VALIDATE_FLOAT);
    $lng  = filter_var($d['longitude'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($name === '' || mb_strlen($name) > 160
        || $lat === false || $lng === false
        || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
        json_out(['message' => 'Enter a name and valid coordinates.'], 422);
    }

    $q = $pdo->prepare('SELECT id FROM location_categories WHERE category_name = ?');
    $q->execute([trim((string)($d['category'] ?? ''))]);
    $categoryId = $q->fetchColumn();
    if (!$categoryId) {
        json_out(['message' => 'Choose a valid category.'], 422);
    }

    $q = $pdo->prepare('SELECT id FROM campus_locations WHERE LOWER(location_name) = LOWER(?) AND id <> ?');
    $q->execute([$name, $ignoreId]);
    if ($q->fetchColumn()) {
        json_out(['message' => 'A location with that name already exists.'], 409);
    }

    $status = null;
    if (array_key_exists('status', $d)) {
        $status = (string)$d['status'];
        if (!in_array($status, LOCATION_STATUSES, true)) {
            json_out(['message' => 'Invalid status.'], 422);
        }
    }

    $accessible = array_key_exists('is_accessible', $d)
        ? (filter_var($d['is_accessible'], FILTER_VALIDATE_BOOLEAN) ? 1 : 0)
        : null;

    return [
        'name'          => $name,
        'category_id'   => (int)$categoryId,
        'department'    => opt($d, 'department', 120),
        'description'   => opt($d, 'description', 5000),
        'latitude'      => $lat,
        'longitude'     => $lng,
        'status'        => $status,
        'is_accessible' => $accessible,
        'floor_info'    => opt($d, 'floor_info', 100),
        'room_info'     => opt($d, 'room_info', 120),
        'opening_hours' => opt($d, 'opening_hours', 120),
        'contact_info'  => opt($d, 'contact_info', 160),
    ];
}

/** Validate and normalise a room payload inside a building or facility. */
function clean_room(PDO $pdo, array $d): array
{
    $locationId = filter_var($d['location_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$locationId) {
        json_out(['message' => 'Please choose a building or location.'], 422);
    }
    $q = $pdo->prepare('SELECT 1 FROM campus_locations WHERE id = ?');
    $q->execute([$locationId]);
    if (!$q->fetchColumn()) {
        json_out(['message' => 'Selected building or location was not found.'], 404);
    }

    $floor = trim((string)($d['floor_label'] ?? ''));
    $name  = trim((string)($d['room_name'] ?? ''));
    if ($floor === '' || mb_strlen($floor) > 60) {
        json_out(['message' => 'Please enter a valid floor (max 60 characters).'], 422);
    }
    if ($name === '' || mb_strlen($name) > 160) {
        json_out(['message' => 'Please enter a room or facility name (max 160 characters).'], 422);
    }

    $roomType = opt($d, 'room_type', 60);
    if ($roomType !== null) {
        $cat = $pdo->prepare('SELECT 1 FROM location_categories WHERE category_name = ?');
        $cat->execute([$roomType]);
        if (!$cat->fetchColumn()) {
            json_out(['message' => 'Choose a valid room type.'], 422);
        }
    }

    $sort = filter_var($d['sort_order'] ?? 0, FILTER_VALIDATE_INT);

    return [
        'location_id'   => (int)$locationId,
        'building_name' => opt($d, 'building_name', 120),
        'floor_label'   => $floor,
        'room_number'   => opt($d, 'room_number', 40),
        'room_name'     => $name,
        'room_type'     => $roomType,
        'notes'         => opt($d, 'notes', 255),
        'sort_order'    => $sort === false ? 0 : (int)$sort,
    ];
}

/* ------------------------------------------------------------------ routing */

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$defaults = ['GET' => 'locations', 'POST' => 'location', 'PUT' => 'location', 'DELETE' => 'location'];
$action = (string)($_GET['action'] ?? ($defaults[$method] ?? ''));

try {
    /* ---- sign in / out ---- */
    if ($method === 'POST' && $action === 'login') {
        require_json();
        $d = input();
        $username = trim((string)($d['username'] ?? ''));
        $password = (string)($d['password'] ?? '');

        $q = $pdo->prepare('SELECT id, full_name, password_hash, role FROM users WHERE username = ? AND active = 1');
        $q->execute([$username]);
        $user = $q->fetch();

        // Always run password_verify so a wrong username and a wrong password take the same time.
        $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringforsalt$' . str_repeat('0', 31);
        if (!password_verify($password, $hash) || !$user) {
            usleep(500000);
            json_out(['message' => 'Invalid username or password.'], 401);
        }

        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$user['id'], 'full_name' => $user['full_name'], 'role' => $user['role']];
        $_SESSION['last_seen'] = time();

        $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);
        audit($pdo, (int)$user['id'], 'login', 'users', (int)$user['id']);
        json_out(['message' => 'Signed in.', 'user' => $_SESSION['user']]);
    }

    if ($method === 'POST' && $action === 'logout') {
        $_SESSION = [];
        session_destroy();
        json_out(['message' => 'Signed out.']);
    }

    if ($method === 'GET' && $action === 'me') {
        $user = current_user();
        json_out(['user' => $user]);
    }

    /* ---- public reads ---- */
    if ($method === 'GET' && $action === 'locations') {
        $showAll = isset($_GET['all']) && current_user() !== null;
        $sql = 'SELECT l.id, l.location_name, c.category_name AS category, c.marker_color,
                       l.department, l.description, l.latitude, l.longitude, l.status,
                       l.is_accessible, l.floor_info, l.room_info, l.opening_hours, l.contact_info, l.updated_at
                FROM campus_locations l
                LEFT JOIN location_categories c ON c.id = l.category_id'
             . ($showAll ? '' : " WHERE l.status <> 'inactive'")
             . ' ORDER BY l.location_name';

        $roomsBy = [];
        $roomRows = $pdo->query(
            'SELECT id, location_id, building_name, floor_label, room_number, room_name, room_type, notes, sort_order
             FROM location_rooms
             ORDER BY sort_order, id'
        )->fetchAll();
        foreach ($roomRows as $rm) {
            $lid = (int)$rm['location_id'];
            $roomsBy[$lid][] = [
                'id'            => (int)$rm['id'],
                'location_id'   => $lid,
                'building_name' => $rm['building_name'],
                'floor_label'   => $rm['floor_label'],
                'room_number'   => $rm['room_number'],
                'room_name'     => $rm['room_name'],
                'room_type'     => $rm['room_type'],
                'notes'         => $rm['notes'],
                'sort_order'    => (int)$rm['sort_order'],
            ];
        }

        $rows = array_map(static function (array $r) use ($roomsBy): array {
            $r['id']            = (int)$r['id'];
            $r['latitude']      = (float)$r['latitude'];
            $r['longitude']     = (float)$r['longitude'];
            $r['is_accessible'] = (bool)$r['is_accessible'];
            $r['rooms']         = $roomsBy[$r['id']] ?? [];
            return $r;
        }, $pdo->query($sql)->fetchAll());
        json_out($rows);
    }

    if ($method === 'GET' && $action === 'categories') {
        json_out($pdo->query('SELECT id, category_name, marker_color FROM location_categories ORDER BY category_name')->fetchAll());
    }

    if ($method === 'GET' && $action === 'notices') {
        $sql = 'SELECT id, title, body, notice_type, starts_at, expires_at
                FROM campus_notices
                WHERE active = 1 AND starts_at <= NOW() AND (expires_at IS NULL OR expires_at > NOW())
                ORDER BY starts_at DESC';
        json_out($pdo->query($sql)->fetchAll());
    }

    /* ---- crowd level: average of the reports from the last 60 minutes ---- */
    if ($method === 'GET' && $action === 'crowd') {
        $rows = $pdo->query(
            "SELECT location_id,
                    AVG(CASE level WHEN 'quiet' THEN 1 WHEN 'moderate' THEN 2 ELSE 3 END) AS score,
                    COUNT(*) AS reports
             FROM crowd_reports
             WHERE created_at >= NOW() - INTERVAL 60 MINUTE
             GROUP BY location_id"
        )->fetchAll();

        json_out(array_map(static function (array $r): array {
            $score = (float)$r['score'];
            return [
                'location_id' => (int)$r['location_id'],
                'level'       => $score >= 2.5 ? 'crowded' : ($score >= 1.5 ? 'moderate' : 'quiet'),
                'reports'     => (int)$r['reports'],
            ];
        }, $rows));
    }

    if ($method === 'POST' && $action === 'crowd_report') {
        require_json();
        $d     = input();
        $id    = filter_var($d['location_id'] ?? null, FILTER_VALIDATE_INT);
        $level = (string)($d['level'] ?? '');
        if (!$id || !in_array($level, CROWD_LEVELS, true) || !public_location($pdo, $id)) {
            json_out(['message' => 'Please choose a place and a crowd level.'], 422);
        }
        // Only a one-way hash of the visitor is stored, to stop repeated reports.
        $hash = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        $q = $pdo->prepare(
            'SELECT 1 FROM crowd_reports
             WHERE reporter_hash = ? AND location_id = ? AND created_at >= NOW() - INTERVAL 10 MINUTE'
        );
        $q->execute([$hash, $id]);
        if ($q->fetchColumn()) {
            json_out(['message' => 'You already reported this place. Try again in 10 minutes.'], 429);
        }
        $pdo->prepare('INSERT INTO crowd_reports (location_id, level, reporter_hash) VALUES (?,?,?)')
            ->execute([$id, $level, $hash]);
        json_out(['message' => 'Thank you. Crowd level recorded.'], 201);
    }

    /* ---- visitor problem reports ---- */
    if ($method === 'POST' && $action === 'feedback') {
        require_json();
        $d    = input();
        $type = (string)($d['report_type'] ?? '');
        $text = trim((string)($d['message'] ?? ''));
        $id   = filter_var($d['location_id'] ?? null, FILTER_VALIDATE_INT) ?: null;

        if (!in_array($type, REPORT_TYPES, true)) {
            json_out(['message' => 'Please choose a problem type.'], 422);
        }
        if (mb_strlen($text) < 5 || mb_strlen($text) > 1000) {
            json_out(['message' => 'Please input a message of 5 to 1000 characters.'], 422);
        }
        if ($id !== null && !public_location($pdo, $id)) {
            $id = null;
        }
        if (time() - (int)($_SESSION['last_feedback'] ?? 0) < 60) {
            json_out(['message' => 'Please wait a minute before sending another report.'], 429);
        }
        $pdo->prepare('INSERT INTO feedback (location_id, report_type, message) VALUES (?,?,?)')
            ->execute([$id, $type, $text]);
        $_SESSION['last_feedback'] = time();
        json_out(['message' => 'Report sent. Thank you!'], 201);
    }

    if ($method === 'GET' && $action === 'feedback') {
        require_login();
        json_out($pdo->query(
            "SELECT f.id, f.report_type, f.message, f.created_at, l.location_name
             FROM feedback f
             LEFT JOIN campus_locations l ON l.id = f.location_id
             WHERE f.status = 'pending'
             ORDER BY f.created_at DESC
             LIMIT 100"
        )->fetchAll());
    }

    if ($method === 'PUT' && $action === 'feedback') {
        $user = require_login();
        require_json();
        $d      = input();
        $id     = filter_var($d['id'] ?? null, FILTER_VALIDATE_INT);
        $status = (string)($d['status'] ?? '');
        if (!$id || !in_array($status, ['accepted', 'declined'], true)) {
            json_out(['message' => 'Invalid report update.'], 422);
        }
        $pdo->prepare('UPDATE feedback SET status = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?')
            ->execute([$status, $user['id'], $id]);
        audit($pdo, $user['id'], 'review_' . $status, 'feedback', $id);
        json_out(['message' => "Report {$status}."]);
    }

    /* ---- campus notices (staff) ---- */
    if ($method === 'POST' && $action === 'notice') {
        $user = require_login();
        require_json();
        $d       = input();
        $title   = trim((string)($d['title'] ?? ''));
        $body    = trim((string)($d['body'] ?? ''));
        $type    = (string)($d['notice_type'] ?? 'info');
        $expires = trim((string)($d['expires_at'] ?? ''));

        if ($title === '' || mb_strlen($title) > 160) {
            json_out(['message' => 'Please input a notice title (max 160 characters).'], 422);
        }
        if ($body === '' || mb_strlen($body) > 2000) {
            json_out(['message' => 'Please input a notice message (max 2000 characters).'], 422);
        }
        if (!in_array($type, NOTICE_TYPES, true)) {
            json_out(['message' => 'Invalid notice type.'], 422);
        }
        if ($expires !== '') {
            $date = DateTime::createFromFormat('Y-m-d\TH:i', $expires);
            if (!$date) {
                json_out(['message' => 'Invalid expiry date.'], 422);
            }
            $expires = $date->format('Y-m-d H:i:00');
            $q = $pdo->prepare('SELECT ? > NOW()');
            $q->execute([$expires]);
            if (!$q->fetchColumn()) {
                json_out(['message' => 'The expiry date must be in the future.'], 422);
            }
        }
        $pdo->prepare(
            'INSERT INTO campus_notices (title, body, notice_type, starts_at, expires_at, posted_by)
             VALUES (?,?,?,NOW(),?,?)'
        )->execute([$title, $body, $type, $expires === '' ? null : $expires, $user['id']]);
        $id = (int)$pdo->lastInsertId();
        audit($pdo, $user['id'], 'create', 'campus_notices', $id, $title);
        json_out(['message' => 'Notice posted.', 'id' => $id], 201);
    }

    if ($method === 'DELETE' && $action === 'notice') {
        $user = require_login();
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            json_out(['message' => 'Valid notice id required.'], 422);
        }
        $pdo->prepare('UPDATE campus_notices SET active = 0 WHERE id = ?')->execute([$id]);
        audit($pdo, $user['id'], 'deactivate', 'campus_notices', $id);
        json_out(['message' => 'Notice removed.']);
    }

    /* ---- administrator writes ---- */
    if ($method === 'POST' && $action === 'location') {
        $user = require_login();
        require_json();
        $f = clean_location($pdo, input());

        $q = $pdo->prepare(
            'INSERT INTO campus_locations
               (location_name, category_id, department, description, latitude, longitude,
                status, is_accessible, floor_info, room_info, opening_hours, contact_info)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?)'
        );
        $q->execute([
            $f['name'], $f['category_id'], $f['department'], $f['description'],
            $f['latitude'], $f['longitude'], $f['status'] ?? 'unknown', $f['is_accessible'] ?? 0,
            $f['floor_info'], $f['room_info'], $f['opening_hours'], $f['contact_info'],
        ]);
        $id = (int)$pdo->lastInsertId();
        audit($pdo, $user['id'], 'create', 'campus_locations', $id, $f['name']);
        json_out(['message' => 'Location saved.', 'id' => $id], 201);
    }

    if ($method === 'PUT' && $action === 'location') {
        $user = require_login();
        require_json();
        $d  = input();
        $id = filter_var($d['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            json_out(['message' => 'Valid location id required.'], 422);
        }
        $f = clean_location($pdo, $d, $id);

        $q = $pdo->prepare(
            'UPDATE campus_locations
             SET location_name = ?, category_id = ?, department = ?, description = ?,
                 latitude = ?, longitude = ?, status = COALESCE(?, status),
                 is_accessible = COALESCE(?, is_accessible), floor_info = ?, room_info = ?,
                 opening_hours = ?, contact_info = ?
             WHERE id = ?'
        );
        $q->execute([
            $f['name'], $f['category_id'], $f['department'], $f['description'],
            $f['latitude'], $f['longitude'], $f['status'], $f['is_accessible'],
            $f['floor_info'], $f['room_info'], $f['opening_hours'], $f['contact_info'], $id,
        ]);

        $exists = $pdo->prepare('SELECT 1 FROM campus_locations WHERE id = ?');
        $exists->execute([$id]);
        if (!$exists->fetchColumn()) {
            json_out(['message' => 'Location not found.'], 404);
        }
        audit($pdo, $user['id'], 'update', 'campus_locations', $id, $f['name']);
        json_out(['message' => 'Location updated.']);
    }

    // DELETE deactivates the location (status = inactive) instead of erasing it.
    // Inactive places disappear from the public map but keep their history and can be restored with PUT.
    if ($method === 'DELETE' && $action === 'location') {
        $user = require_login();
        $d  = input();
        $id = filter_var($d['id'] ?? ($_GET['id'] ?? null), FILTER_VALIDATE_INT);
        if (!$id) {
            json_out(['message' => 'Valid location id required.'], 422);
        }
        $q = $pdo->prepare("UPDATE campus_locations SET status = 'inactive' WHERE id = ?");
        $q->execute([$id]);

        $exists = $pdo->prepare('SELECT 1 FROM campus_locations WHERE id = ?');
        $exists->execute([$id]);
        if (!$exists->fetchColumn()) {
            json_out(['message' => 'Location not found.'], 404);
        }
        audit($pdo, $user['id'], 'deactivate', 'campus_locations', $id);
        json_out(['message' => 'Location deactivated.']);
    }

    /* ---- building rooms / floors (staff) ---- */
    if ($method === 'POST' && $action === 'room') {
        $user = require_login();
        require_json();
        $r = clean_room($pdo, input());

        $q = $pdo->prepare(
            'INSERT INTO location_rooms
               (location_id, building_name, floor_label, room_number, room_name, room_type, notes, sort_order)
             VALUES (?,?,?,?,?,?,?,?)'
        );
        $q->execute([
            $r['location_id'], $r['building_name'], $r['floor_label'],
            $r['room_number'], $r['room_name'], $r['room_type'], $r['notes'], $r['sort_order'],
        ]);
        $id = (int)$pdo->lastInsertId();
        audit($pdo, $user['id'], 'create', 'location_rooms', $id, $r['room_name']);
        json_out(['message' => 'Room added.', 'id' => $id], 201);
    }

    if ($method === 'PUT' && $action === 'room') {
        $user = require_login();
        require_json();
        $d  = input();
        $id = filter_var($d['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            json_out(['message' => 'Valid room id required.'], 422);
        }
        $r = clean_room($pdo, $d);

        $exists = $pdo->prepare('SELECT 1 FROM location_rooms WHERE id = ?');
        $exists->execute([$id]);
        if (!$exists->fetchColumn()) {
            json_out(['message' => 'Room not found.'], 404);
        }

        $q = $pdo->prepare(
            'UPDATE location_rooms
             SET location_id = ?, building_name = ?, floor_label = ?, room_number = ?,
                 room_name = ?, room_type = ?, notes = ?, sort_order = ?
             WHERE id = ?'
        );
        $q->execute([
            $r['location_id'], $r['building_name'], $r['floor_label'],
            $r['room_number'], $r['room_name'], $r['room_type'], $r['notes'], $r['sort_order'], $id,
        ]);
        audit($pdo, $user['id'], 'update', 'location_rooms', $id, $r['room_name']);
        json_out(['message' => 'Room updated.']);
    }

    if ($method === 'DELETE' && $action === 'room') {
        $user = require_login();
        $d    = input();
        $id   = filter_var($d['id'] ?? ($_GET['id'] ?? null), FILTER_VALIDATE_INT);
        if (!$id) {
            json_out(['message' => 'Valid room id required.'], 422);
        }
        $q = $pdo->prepare('DELETE FROM location_rooms WHERE id = ?');
        $q->execute([$id]);
        if ($q->rowCount() === 0) {
            json_out(['message' => 'Room not found.'], 404);
        }
        audit($pdo, $user['id'], 'delete', 'location_rooms', $id);
        json_out(['message' => 'Room removed.']);
    }

    json_out(['message' => 'Endpoint not found.'], 404);
} catch (Throwable $e) {
    error_log('api.php error: ' . $e->getMessage());
    json_out(['message' => 'The request could not be completed.'], 500);
}