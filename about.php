<?php
/** About page: summary, objective, education snapshot, timeline, achievements. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle       = 'About | ' . setting('full_name');
$pageDescription = setting('about_subtitle');
$activePage      = 'about.php';

$timeline     = get_experience();
$education    = get_education();
$achievements = setting_list('about_achievements');
$certs        = get_certifications();

require __DIR__ . '/header.php';
?>

<section class="section" id="summary">
  <div class="container">
    <h1 class="section-title reveal"><?= e(setting('about_title')) ?></h1>
    <p class="section-subtitle reveal"><?= e(setting('about_subtitle')) ?></p>

    <div class="grid-2">
      <article class="card reveal slide-left" data-tilt>
        <h3><?= e(setting('about_summary_heading')) ?></h3>
        <p><?= e(setting('about_professional_summary')) ?></p>
        <h4><?= e(setting('about_objective_heading')) ?></h4>
        <p><?= e(setting('about_career_objective')) ?></p>
      </article>

      <article class="card reveal slide-right" data-tilt>
        <h3>Education</h3>
        <?php if (!$education): ?>
          <p>No education entries yet.</p>
        <?php endif; ?>
        <?php foreach (array_slice($education, 0, 2) as $row): ?>
          <p>
            <strong><?= e($row['degree']) ?></strong><br>
            <span><?= e($row['institution']) ?><?= $row['end_year'] !== '' ? ' &middot; ' . e($row['start_year'] . ' - ' . $row['end_year']) : '' ?></span><br>
            <span><?= e($row['description']) ?></span>
          </p>
        <?php endforeach; ?>
        <h4>Experience Focus</h4>
        <p><?= e(setting('experience_subtitle')) ?></p>
        <div class="btn-row">
          <a class="btn ghost small" href="education.php">All education</a>
          <a class="btn ghost small" href="experience.php">All experience</a>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section" id="timeline">
  <div class="container">
    <h2 class="section-title reveal"><?= e(setting('about_timeline_title')) ?></h2>
    <div class="card reveal">
      <div class="timeline">
        <?php if (!$timeline): ?>
          <p class="empty-note">No timeline entries yet.</p>
        <?php endif; ?>
        <?php foreach ($timeline as $item): ?>
          <article class="timeline-item">
            <h4><?= e(period_label($item)) ?>: <?= e($item['role']) ?></h4>
            <?php if ($item['company'] !== ''): ?>
              <p class="muted-line"><?= e($item['company']) ?><?= $item['location'] !== '' ? ' &middot; ' . e($item['location']) : '' ?></p>
            <?php endif; ?>
            <p><?= e($item['description']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section" id="achievements">
  <div class="container">
    <h2 class="section-title reveal"><?= e(setting('about_achievements_title')) ?></h2>
    <div class="grid-2">
      <article class="card reveal" data-tilt>
        <h3>Notable Achievements</h3>
        <ul>
          <?php foreach ($achievements as $item): ?>
            <li><?= e($item) ?></li>
          <?php endforeach; ?>
        </ul>
      </article>

      <article class="card reveal" data-tilt>
        <h3>Certifications</h3>
        <ul>
          <?php foreach (array_slice($certs, 0, 6) as $cert): ?>
            <li><?= e($cert['title']) ?><?= $cert['issuer'] !== '' ? ' &mdash; ' . e($cert['issuer']) : '' ?></li>
          <?php endforeach; ?>
        </ul>
        <div class="btn-row">
          <a class="btn ghost small" href="certifications.php">All certifications</a>
          <?php if (setting('resume_file') !== ''): ?>
            <a class="btn ghost small" href="<?= e_url(setting('resume_file')) ?>" download>
              <i class="fa-solid fa-file-arrow-down"></i> Resume
            </a>
          <?php endif; ?>
        </div>
      </article>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
