<?php
/** Education page: degrees and academic background. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle       = 'Education | ' . setting('full_name');
$pageDescription = setting('education_subtitle');
$activePage      = 'education.php';

$education = get_education();

require __DIR__ . '/header.php';
?>

<section class="section" id="education">
  <div class="container">
    <h1 class="section-title reveal"><?= e(setting('education_title')) ?></h1>
    <p class="section-subtitle reveal"><?= e(setting('education_subtitle')) ?></p>

    <?php if (!$education): ?>
      <p class="empty-note">No education entries yet.</p>
    <?php endif; ?>

    <div class="grid-2">
      <?php foreach ($education as $row): ?>
        <article class="card reveal" data-tilt>
          <h3><?= e($row['degree']) ?></h3>
          <p class="muted-line">
            <?= e($row['institution']) ?>
            <?php
              $years = trim($row['start_year'] . ($row['end_year'] !== '' ? ' - ' . $row['end_year'] : ''));
            ?>
            <?php if ($years !== ''): ?>&middot; <?= e($years) ?><?php endif; ?>
          </p>
          <?php if ($row['field'] !== ''): ?>
            <p class="detail-line"><strong>Field:</strong> <?= e($row['field']) ?></p>
          <?php endif; ?>
          <?php if ($row['grade'] !== ''): ?>
            <p class="detail-line"><strong>Grade:</strong> <?= e($row['grade']) ?></p>
          <?php endif; ?>
          <p><?= nl2br(e($row['description'])) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
