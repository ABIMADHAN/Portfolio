<?php
/**
 * Public site header. Include after setting $pageTitle, $pageDescription and
 * $activePage in the calling page.
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) {
    require_once __DIR__ . '/config.php';
}

start_session();

$pageTitle       = $pageTitle       ?? setting('site_title');
$pageDescription = $pageDescription ?? setting('meta_description');
$activePage      = $activePage      ?? '';

$navItems = [
    'index.php'          => 'Home',
    'about.php'          => 'About',
    'skills.php'         => 'Skills',
    'projects.php'       => 'Projects',
    'experience.php'     => 'Experience',
    'education.php'      => 'Education',
    'certifications.php' => 'Certifications',
    'contact.php'        => 'Contact',
];
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <script>
    (function () {
      var theme = "light";
      try { theme = localStorage.getItem("portfolio-theme-v2") || "light"; } catch (e) {}
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="author" content="<?= e(setting('full_name')) ?>">
  <meta name="robots" content="index,follow">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="<?= e_url(setting('profile_image')) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" type="image/svg+xml" href="favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="style.css?v=2">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body data-page="<?= e($activePage) ?>">
  <a class="skip-link" href="#main">Skip to main content</a>
  <div class="preloader" data-preloader aria-hidden="true">
    <div class="preloader-mark"><?= e(setting('brand_mark')) ?></div>
  </div>
  <div class="page-transition" data-page-transition></div>
  <div class="cursor-dot" aria-hidden="true"></div>
  <div class="cursor-ring" aria-hidden="true"></div>
  <div class="progress-bar" data-scroll-progress aria-hidden="true"></div>

  <header class="site-header">
    <div class="nav-wrap">
      <a class="brand" href="index.php" aria-label="Homepage">
        <span class="brand-mark"><?= e(setting('brand_mark')) ?></span>
        <span class="brand-text"><?= e(setting('brand_name')) ?></span>
      </a>
      <nav aria-label="Primary navigation">
        <ul class="nav-links" data-nav-links>
          <?php foreach ($navItems as $href => $label): ?>
            <li>
              <a class="nav-link<?= $activePage === $href ? ' active' : '' ?>"
                 href="<?= e($href) ?>"><?= e($label) ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <div class="nav-cta">
        <button type="button" class="theme-toggle" data-theme-toggle
                aria-label="Toggle theme" aria-pressed="true">
          <span data-theme-icon>☀</span>
        </button>
        <button type="button" class="menu-toggle" data-menu-toggle
                aria-label="Open menu" aria-expanded="false">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <main id="main">
