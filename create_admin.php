<?php
declare(strict_types=1);

require __DIR__ . '/db.php';   // provides $pdo

$remote = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($remote, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('This setup page only works on localhost.');
}

$done = '';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $name = trim((string)($_POST['full_name'] ?? ''));
    $user = trim((string)($_POST['username'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');
    $role = ($_POST['role'] ?? 'admin') === 'editor' ? 'editor' : 'admin';

    if ($name === '' || $user === '' || strlen($pass) < 10) {
        $error = 'Fill in every field. The password needs at least 10 characters.';
    } else {
        try {
            $q = $pdo->prepare('INSERT INTO users (full_name, username, password_hash, role) VALUES (?,?,?,?)');
            $q->execute([$name, $user, password_hash($pass, PASSWORD_DEFAULT), $role]);
            $done = 'Account created. Delete create_admin.php now, then sign in at admin.php.';
        } catch (PDOException $e) {
            $error = 'Could not create the account (the username may already exist).';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Create administrator</title>
<style>
  :root{--bg:#f6faff;--yellow:#ffde70;--navy:#173b64;--line:#d3deec}
  *{box-sizing:border-box}
  body{margin:0;min-height:100vh;display:grid;place-items:center;padding:16px;background:var(--bg);font:15px/1.45 "Segoe UI",system-ui,Arial,sans-serif;color:#10263f}
  form{width:100%;max-width:400px;background:#fff;border:1px solid var(--line);border-top:5px solid var(--yellow);border-radius:12px;padding:20px;box-shadow:0 2px 12px #173b6420}
  h1{margin:0 0 4px;font-size:1.2rem;color:var(--navy)}
  p.s{margin:0 0 8px;color:#5b6f86;font-size:.9rem}
  label{display:block;margin:10px 0 4px;font-size:.82rem;font-weight:600;color:#5b6f86}
  input,select,button{width:100%;padding:10px 11px;border:1px solid var(--line);border-radius:9px;font:inherit}
  button{margin-top:14px;border:0;background:var(--navy);color:#fff;font-weight:600;cursor:pointer}
  .ok{background:#e8f4c8;color:#41570a;padding:10px;border-radius:9px;margin-top:10px}
  .er{background:#fde4e4;color:#8a1c1c;padding:10px;border-radius:9px;margin-top:10px}
  :focus-visible{outline:3px solid var(--navy);outline-offset:2px}
</style>
</head>
<body>
<form method="post" autocomplete="off">
  <h1>Create administrator</h1>
  <p class="s">One-time setup. Delete this file when finished.</p>
  <?php if ($done): ?><div class="ok"><?= htmlspecialchars($done) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="er"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <label for="full_name">Full name</label>
  <input id="full_name" name="full_name" required maxlength="150">
  <label for="username">Username</label>
  <input id="username" name="username" required maxlength="80">
  <label for="password">Password (10+ characters)</label>
  <input id="password" name="password" type="password" required minlength="10">
  <label for="role">Role</label>
  <select id="role" name="role"><option value="admin">Admin</option><option value="editor">Editor</option></select>
  <button type="submit">Create account</button>
</form>
</body>
</html>