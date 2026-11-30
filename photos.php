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

const MAX_BYTES        = 4 * 1024 * 1024;   // 4 MB per photo
const MAX_PER_LOCATION = 6;
const IDLE_SECONDS     = 1800;
const UPLOAD_DIR       = __DIR__ . '/uploads';
const UPLOAD_URL       = 'uploads';
const ALLOWED_TYPES    = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

function staff(): array
{
    $u = $_SESSION['user'] ?? null;
    if (!$u) {
        json_out(['message' => 'Please sign in.'], 401);
    }
    if (time() - (int)($_SESSION['last_seen'] ?? 0) > IDLE_SECONDS) {
        $_SESSION = [];
        session_destroy();
        json_out(['message' => 'Please sign in.'], 401);
    }
    $_SESSION['last_seen'] = time();
    if (!in_array($u['role'], ['admin', 'editor'], true)) {
        json_out(['message' => 'You do not have permission to do that.'], 403);
    }
    return $u;
}

/** A custom header cannot be sent by a cross-site form, so this blocks simple cross-site posts. */
function require_ajax(): void
{
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'fetch') {
        json_out(['message' => 'Invalid request.'], 400);
    }
}

function audit(PDO $pdo, int $userId, string $action, ?int $recordId, string $details = ''): void
{
    $q = $pdo->prepare('INSERT INTO audit_log (user_id, action, table_name, record_id, details) VALUES (?,?,?,?,?)');
    $q->execute([$userId, $action, 'building_images', $recordId, mb_substr($details, 0, 255)]);
}

function ensure_upload_dir(): void
{
    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0755, true) && !is_dir(UPLOAD_DIR)) {
        json_out(['message' => 'Could not create the uploads folder.'], 500);
    }
    $ht = UPLOAD_DIR . '/.htaccess';
    if (!is_file($ht)) {
        file_put_contents($ht, "Options -Indexes\n<FilesMatch \"\\.(php|phtml|phar|html?)$\">\n  Require all denied\n</FilesMatch>\n");
    }
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = (string)($_GET['action'] ?? '');

try {
    /* Public: list photos (the map shows them in the details panel). */
    if ($method === 'GET') {
        $rows = $pdo->query('SELECT id, location_id, image_path, caption FROM building_images ORDER BY id')->fetchAll();
        $photos = array_map(static fn(array $r): array => [
            'id'          => (int)$r['id'],
            'location_id' => (int)$r['location_id'],
            'url'         => UPLOAD_URL . '/' . basename((string)$r['image_path']),
            'caption'     => $r['caption'],
        ], $rows);
        json_out(['photos' => $photos]);
    }

    /* Staff: upload a photo. */
    if ($method === 'POST' && $action === 'upload') {
        require_ajax();
        $user = staff();

        $locationId = filter_var($_POST['location_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$locationId) {
            json_out(['message' => 'Valid location id required.'], 422);
        }
        $q = $pdo->prepare('SELECT 1 FROM campus_locations WHERE id = ?');
        $q->execute([$locationId]);
        if (!$q->fetchColumn()) {
            json_out(['message' => 'Location not found.'], 404);
        }

        $file = $_FILES['photo'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $err = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
            $msg = in_array($err, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                ? 'The photo is too large (max 4 MB).' : 'No photo was received.';
            json_out(['message' => $msg], 422);
        }
        if ($file['size'] > MAX_BYTES) {
            json_out(['message' => 'The photo is too large (max 4 MB).'], 422);
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(ALLOWED_TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
            json_out(['message' => 'Only JPG, PNG or WebP images are allowed.'], 422);
        }

        $q = $pdo->prepare('SELECT COUNT(*) FROM building_images WHERE location_id = ?');
        $q->execute([$locationId]);
        if ((int)$q->fetchColumn() >= MAX_PER_LOCATION) {
            json_out(['message' => 'This location already has ' . MAX_PER_LOCATION . ' photos. Remove one first.'], 422);
        }

        $caption = trim((string)($_POST['caption'] ?? ''));
        if (mb_strlen($caption) > 200) {
            json_out(['message' => 'Caption is too long (max 200 characters).'], 422);
        }

        ensure_upload_dir();
        $name = bin2hex(random_bytes(12)) . '.' . ALLOWED_TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $name)) {
            json_out(['message' => 'Could not save the photo.'], 500);
        }

        $q = $pdo->prepare('INSERT INTO building_images (location_id, image_path, caption) VALUES (?,?,?)');
        $q->execute([$locationId, $name, $caption === '' ? null : $caption]);
        $id = (int)$pdo->lastInsertId();
        audit($pdo, (int)$user['id'], 'photo_add', $id, "location {$locationId}");
        json_out(['message' => 'Photo uploaded.', 'id' => $id], 201);
    }

    /* Staff: remove a photo. */
    if ($method === 'POST' && $action === 'delete') {
        require_ajax();
        $user = staff();
        $raw  = json_decode((string)file_get_contents('php://input'), true);
        $id   = filter_var(is_array($raw) ? ($raw['id'] ?? null) : null, FILTER_VALIDATE_INT);
        if (!$id) {
            json_out(['message' => 'Valid photo id required.'], 422);
        }
        $q = $pdo->prepare('SELECT image_path FROM building_images WHERE id = ?');
        $q->execute([$id]);
        $path = $q->fetchColumn();
        if ($path === false) {
            json_out(['message' => 'Photo not found.'], 404);
        }
        $pdo->prepare('DELETE FROM building_images WHERE id = ?')->execute([$id]);
        $file = UPLOAD_DIR . '/' . basename((string)$path);
        if (is_file($file)) {
            @unlink($file);
        }
        audit($pdo, (int)$user['id'], 'photo_remove', $id);
        json_out(['message' => 'Photo removed.']);
    }

    json_out(['message' => 'Endpoint not found.'], 404);
} catch (Throwable $e) {
    error_log('photos.php error: ' . $e->getMessage());
    json_out(['message' => 'The request could not be completed.'], 500);
}