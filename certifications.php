<?php
/** Certifications page: credentials with optional certificate images. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle       = 'Certifications | ' . setting('full_name');
$pageDescription = setting('certifications_subtitle');
$activePage      = 'certifications.php';

$certifications = get_certifications();

require __DIR__ . '/header.php';
?>

<section class="section" id="certifications">
  <div class="container">
    <h1 class="section-title reveal"><?= e(setting('certifications_title')) ?></h1>
    <p class="section-subtitle reveal"><?= e(setting('certifications_subtitle')) ?></p>

    <?php if (!$certifications): ?>
      <p class="empty-note">No certifications published yet.</p>
    <?php endif; ?>

    <div class="cert-grid cert-grid-auto">
      <?php foreach ($certifications as $cert): ?>
        <article class="card reveal" data-tilt>
          <?php if ($cert['image'] !== ''): ?>
            <img class="project-thumb" src="<?= e_url($cert['image']) ?>"
                 alt="<?= e($cert['title']) ?> certificate" loading="lazy">
          <?php endif; ?>

          <h3><?= e($cert['title']) ?></h3>
          <p class="muted-line">
            <?= e($cert['issuer']) ?>
            <?php if ($cert['issue_date'] !== ''): ?>&middot; <?= e($cert['issue_date']) ?><?php endif; ?>
          </p>
          <p><?= e($cert['description']) ?></p>

          <?php if ($cert['credential_url'] !== ''): ?>
            <a class="btn ghost small" href="<?= e_url($cert['credential_url']) ?>" target="_blank" rel="noopener">
              <i class="fa-solid fa-arrow-up-right-from-square"></i> Verify credential
            </a>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
