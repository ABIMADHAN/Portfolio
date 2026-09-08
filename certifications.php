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
            <?php if (str_ends_with(strtolower($cert['image']), '.pdf')): ?>
              <div class="pdf-preview-box" style="background: rgba(255,255,255,0.05); border: 1px dashed var(--border-color, #ccc); border-radius: 8px; padding: 20px; text-align: center; margin-bottom: 16px;">
                <i class="fa-solid fa-file-pdf" style="font-size: 2.5rem; color: var(--primary, #3b82f6); margin-bottom: 8px;"></i>
                <div style="font-size: 0.85rem; opacity: 0.8;">Certificate PDF Document</div>
              </div>
            <?php else: ?>
              <a href="<?= e_url($cert['image']) ?>" target="_blank" rel="noopener" aria-label="View certificate full image">
                <img class="project-thumb" src="<?= e_url($cert['image']) ?>"
                     alt="<?= e($cert['title']) ?> certificate" loading="lazy">
              </a>
            <?php endif; ?>
          <?php endif; ?>

          <h3><?= e($cert['title']) ?></h3>
          <p class="muted-line">
            <?= e($cert['issuer']) ?>
            <?php if ($cert['issue_date'] !== ''): ?>&middot; <?= e($cert['issue_date']) ?><?php endif; ?>
          </p>
          <p><?= e($cert['description']) ?></p>

          <div class="btn-row" style="margin-top: 16px;">
            <?php if ($cert['image'] !== ''): ?>
              <a class="btn ghost small" href="<?= e_url($cert['image']) ?>" target="_blank" rel="noopener">
                <i class="fa-solid <?= str_ends_with(strtolower($cert['image']), '.pdf') ? 'fa-file-pdf' : 'fa-expand' ?>"></i>
                <?= str_ends_with(strtolower($cert['image']), '.pdf') ? 'View PDF Certificate' : 'View Certificate Image' ?>
              </a>
            <?php endif; ?>

            <?php if ($cert['credential_url'] !== ''): ?>
              <a class="btn ghost small" href="<?= e_url($cert['credential_url']) ?>" target="_blank" rel="noopener">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Verify Credential
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
