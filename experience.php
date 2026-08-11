<?php
/** Experience page: roles and project work as a vertical timeline. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle       = 'Experience | ' . setting('full_name');
$pageDescription = setting('experience_subtitle');
$activePage      = 'experience.php';

$experience = get_experience();

require __DIR__ . '/header.php';
?>

<section class="section" id="experience">
  <div class="container">
    <h1 class="section-title reveal"><?= e(setting('experience_title')) ?></h1>
    <p class="section-subtitle reveal"><?= e(setting('experience_subtitle')) ?></p>

    <?php if (!$experience): ?>
      <p class="empty-note">No experience entries yet.</p>
    <?php endif; ?>

    <div class="card reveal">
      <div class="timeline">
        <?php foreach ($experience as $row): ?>
          <article class="timeline-item">
            <h4>
              <?= e($row['role']) ?>
              <?php if (!empty($row['is_current'])): ?>
                <span class="badge">Current</span>
              <?php endif; ?>
            </h4>
            <p class="muted-line">
              <?= e($row['company']) ?><?= $row['location'] !== '' ? ' &middot; ' . e($row['location']) : '' ?>
              <?php if (period_label($row) !== ''): ?>
                &middot; <?= e(period_label($row)) ?>
              <?php endif; ?>
            </p>
            <p><?= nl2br(e($row['description'])) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
