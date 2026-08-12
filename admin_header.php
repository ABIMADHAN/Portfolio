<?php
/**
 * Admin chrome. Include after require_login() and after setting $adminTitle
 * and $activeAdmin in the calling page.
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) {
    require_once __DIR__ . '/config.php';
}

$adminTitle  = $adminTitle  ?? 'Dashboard';
$activeAdmin = $activeAdmin ?? '';

$user   = current_user();
$unread = count_unread_messages();

$adminNav = [
    'dashboard.php'      => ['Dashboard',      'fa-gauge-high'],
    'projects_admin.php' => ['Projects',       'fa-diagram-project'],
    'skills_admin.php'   => ['Skills',         'fa-layer-group'],
    'experience_admin.php' => ['Experience',   'fa-briefcase'],
    'education_admin.php'  => ['Education',    'fa-graduation-cap'],
    'certifications_admin.php' => ['Certifications', 'fa-award'],
    'messages.php'       => ['Messages',       'fa-envelope'],
    'settings.php'       => ['Site Content',   'fa-sliders'],
    'profile.php'        => ['Account',        'fa-user-shield'],
];
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($adminTitle) ?> | Admin</title>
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
<body class="admin-body">
  <div class="admin-shell">
    <aside class="admin-side" data-admin-side>
      <a class="admin-brand" href="dashboard.php">
        <span class="admin-mark"><?= e(setting('brand_mark')) ?></span>
        <span><?= e(setting('brand_name')) ?></span>
      </a>

      <nav class="admin-nav" aria-label="Admin sections">
        <?php foreach ($adminNav as $href => [$label, $icon]): ?>
          <a class="admin-nav-link<?= $activeAdmin === $href ? ' active' : '' ?>" href="<?= e($href) ?>">
            <i class="fa-solid <?= e($icon) ?>"></i>
            <span><?= e($label) ?></span>
            <?php if ($href === 'messages.php' && $unread > 0): ?>
              <span class="pill"><?= $unread ?></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <div class="admin-side-foot">
        <a class="admin-nav-link" href="index.php" target="_blank" rel="noopener">
          <i class="fa-solid fa-arrow-up-right-from-square"></i><span>View site</span>
        </a>
        <a class="admin-nav-link danger" href="logout.php">
          <i class="fa-solid fa-right-from-bracket"></i><span>Sign out</span>
        </a>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-top">
        <button class="admin-burger" type="button" data-admin-toggle aria-label="Toggle menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <h1><?= e($adminTitle) ?></h1>
        <div class="admin-user">
          <i class="fa-solid fa-user-shield"></i>
          <span><?= e($user['name'] !== '' ? $user['name'] : $user['username']) ?></span>
        </div>
      </header>

      <div class="admin-content">
        <?php render_flash(); ?>
