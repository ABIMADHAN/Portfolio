<?php
/** Admin sign-in form. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

start_session();

// Already signed in? Go straight to the dashboard.
if (is_logged_in()) {
    redirect('dashboard.php');
}

$error    = '';
$username = '';

if (is_post()) {
    $username = post_str('username');
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_valid()) {
        $error = 'Security check failed. Please try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Enter both a username and a password.';
    } elseif (!login_admin($username, $password)) {
        // Slow brute-force attempts down a little without blocking the server.
        usleep(400000);
        $error = 'Invalid username or password.';
    } else {
        redirect('dashboard.php');
    }
}

$flash = take_flash();
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login | <?= e(setting('brand_name')) ?></title>
  <meta name="robots" content="noindex,nofollow">
  <link rel="icon" type="image/svg+xml" href="favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="admin.css?v=2">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body class="login-body">
  <main class="login-shell">
    <form class="login-card" method="post" action="login.php">
      <?= csrf_field() ?>

      <div class="login-mark"><?= e(setting('brand_mark')) ?></div>
      <h1>Admin Panel</h1>
      <p class="login-sub">Sign in to manage your portfolio content.</p>

      <?php if ($flash): ?>
        <div class="alert <?= ($flash['kind'] ?? '') === 'error' ? 'error' : 'success' ?>">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>

      <?php if ($error !== ''): ?>
        <div class="alert error"><?= e($error) ?></div>
      <?php endif; ?>

      <label for="username">Username</label>
      <input class="input" id="username" name="username" type="text"
             value="<?= e($username) ?>" autocomplete="username" required autofocus>

      <label for="password">Password</label>
      <input class="input" id="password" name="password" type="password"
             autocomplete="current-password" required>

      <button class="btn primary block" type="submit">
        <i class="fa-solid fa-right-to-bracket"></i> Sign in
      </button>

      <a class="login-back" href="index.php">
        <i class="fa-solid fa-arrow-left"></i> Back to portfolio
      </a>
    </form>
  </main>
</body>
</html>
