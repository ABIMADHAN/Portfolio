<?php
/** Skills page: the full skill matrix grouped by category. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle       = 'Skills | ' . setting('full_name');
$pageDescription = setting('skills_subtitle');
$activePage      = 'skills.php';

// Group by category while keeping the admin-defined sort order.
$grouped = [];
foreach (get_skills() as $skill) {
    $grouped[$skill['category'] !== '' ? $skill['category'] : 'General'][] = $skill;
}

require __DIR__ . '/header.php';
?>

<section class="section" id="skills">
  <div class="container">
    <h1 class="section-title reveal"><?= e(setting('skills_title')) ?></h1>
    <p class="section-subtitle reveal"><?= e(setting('skills_subtitle')) ?></p>

    <?php if (!$grouped): ?>
      <p class="empty-note">No skills published yet.</p>
    <?php endif; ?>

    <?php foreach ($grouped as $category => $skills): ?>
      <h2 class="group-title reveal"><?= e($category) ?></h2>
      <div class="skills-grid">
        <?php foreach ($skills as $skill): ?>
          <article class="card skill-card reveal" data-tilt>
            <div class="label">
              <span><?= e($skill['name']) ?></span><strong><?= (int) $skill['percent'] ?>%</strong>
            </div>
            <div class="skill-bar">
              <div class="skill-fill" data-skill="<?= (int) $skill['percent'] ?>"></div>
            </div>
            <p><?= e($skill['description']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
