<?php
declare(strict_types=1);

require __DIR__ . '/db.php';   // provides $pdo

$remote = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($remote, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('This page only works on localhost.');
}

$done = '';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $user = trim((string)($_POST['username'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');

    if ($user === '' || strlen($pass) < 10) {
        $error = 'Enter the username. The new password needs at least 10 characters.';
    } else {
        $q = $pdo->prepare('UPDATE users SET password_hash = ?, active = 1 WHERE username = ?');
        $q->execute([password_hash($pass, PASSWORD_DEFAULT), $user]);
        $exists = $pdo->prepare('SELECT 1 FROM users WHERE username = ?');
        $exists->execute([$user]);
        if ($exists->fetchColumn()) {
            $done = 'Password reset. Delete reset_password.php now, then sign in at admin.php.';
        } else {
            $error = 'No account with that username.';
        }
    }
}

$names = $pdo->query('SELECT username, role FROM users ORDER BY username')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reset password</title>
<style>
  :root{--bg:#f6faff;--yellow:#ffde70;--navy:#173b64;--line:#d3deec}
  *{box-sizing:border-box}
  body{margin:0;min-height:100vh;display:grid;place-items:center;padding:16px;background:var(--bg);font:15px/1.45 "Segoe UI",system-ui,Arial,sans-serif;color:#10263f}
  form{width:100%;max-width:400px;background:#fff;border:1px solid var(--line);border-top:5px solid var(--yellow);border-radius:12px;padding:20px}
  h1{margin:0 0 4px;font-size:1.2rem;color:var(--navy)}
  p.s{margin:0 0 8px;color:#5b6f86;font-size:.9rem}
  label{display:block;margin:10px 0 4px;font-size:.82rem;font-weight:600;color:#5b6f86}
  input,button{width:100%;padding:10px 11px;border:1px solid var(--line);border-radius:9px;font:inherit}
  button{margin-top:14px;border:0;background:var(--navy);color:#fff;font-weight:600;cursor:pointer}
  .ok{background:#dbe9f9;color:var(--navy);padding:10px;border-radius:9px;margin-top:10px}
  .er{background:#fff6d6;color:#7a5a00;padding:10px;border-radius:9px;margin-top:10px}
  ul{margin:6px 0 0;padding-left:18px}
</style>
</head>
<body>
<form method="post" autocomplete="off">
  <h1>Reset password</h1>
  <p class="s">One-time use. Delete this file when finished.</p>
  <?php if ($done): ?><div class="ok"><?= htmlspecialchars($done) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="er"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <p class="s">Existing accounts:</p>
  <ul>
    <?php foreach ($names as $n): ?>
      <li><?= htmlspecialchars($n['username']) ?> (<?= htmlspecialchars($n['role']) ?>)</li>
    <?php endforeach; ?>
    <?php if (!$names): ?><li>None yet. Use create_admin.php instead.</li><?php endif; ?>
  </ul>
  <label for="username">Username</label>
  <input id="username" name="username" required maxlength="80">
  <label for="password">New password (10+ characters)</label>
  <input id="password" name="password" type="password" required minlength="10">
  <button type="submit">Reset password</button>
</form>
</body>
</html>