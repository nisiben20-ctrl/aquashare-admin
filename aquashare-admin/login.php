<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if ($email === '' || $pass === '') {
        $error = 'Email and password are required.';
    } else {
        $stmt = db()->prepare('SELECT * FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($pass, $admin['password_hash'])) {
            login_admin($admin);
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Invalid credentials.';
    }
}
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign in · <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<div class="login-wrap">
  <form class="login-card" method="post" action="login.php">
    <h1><?= e(APP_NAME) ?></h1>
    <p class="subtitle"><?= e(APP_TAGLINE) ?></p>
    <?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="field">
      <label>Email</label>
      <input type="email" name="email" required autofocus value="<?= e($_POST['email'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Password</label>
      <input type="password" name="password" required>
    </div>
    <button class="btn primary" type="submit">Sign in</button>
    <div class="hint">Default: admin@aquashare.cm / admin123</div>
  </form>
</div>
</body></html>
