<?php
/** Projects page: filterable case-study grid. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle       = 'Projects | ' . setting('full_name');
$pageDescription = setting('projects_page_subtitle');
$activePage      = 'projects.php';

$projects   = get_projects();
$categories = project_categories();

require __DIR__ . '/header.php';
?>

<section class="section" id="projects">
  <div class="container">
    <h1 class="section-title reveal"><?= e(setting('projects_page_title')) ?></h1>
    <p class="section-subtitle reveal"><?= e(setting('projects_page_subtitle')) ?></p>

    <?php if ($categories): ?>
      <div class="filter-row reveal" role="toolbar" aria-label="Project filter">
        <button class="filter-btn active" type="button" data-filter-btn="all">All</button>
        <?php foreach ($categories as $category): ?>
          <button class="filter-btn" type="button" data-filter-btn="<?= e($category) ?>">
            <?= e(ucfirst($category)) ?>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="projects-grid">
      <?php if (!$projects): ?>
        <p class="empty-note">No projects published yet.</p>
      <?php endif; ?>

      <?php foreach ($projects as $project): ?>
        <article class="card project-card reveal"
                 id="project-<?= (int) $project['id'] ?>"
                 data-project-category="<?= e($project['category']) ?>" data-tilt>

          <?php if ($project['image'] !== ''): ?>
            <img class="project-thumb" src="<?= e_url($project['image']) ?>"
                 alt="<?= e($project['title']) ?>" loading="lazy">
          <?php endif; ?>

          <h3><?= e($project['title']) ?></h3>
          <p><?= e($project['summary']) ?></p>

          <?php if ($project['tags'] !== ''): ?>
            <div class="tag-row">
              <?php foreach (csv_to_list($project['tags']) as $tag): ?>
                <span class="tag"><?= e($tag) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <?php
            $detailFields = [
                'Key Features' => $project['features'],
                'Challenge'    => $project['challenge'],
                'Solution'     => $project['solution'],
                'Architecture' => $project['architecture'],
            ];
          ?>
          <?php foreach ($detailFields as $label => $value): ?>
            <?php if ((string) $value !== ''): ?>
              <p class="detail-line"><strong><?= e($label) ?>:</strong> <?= e($value) ?></p>
            <?php endif; ?>
          <?php endforeach; ?>

          <?php if ((string) $project['impact'] !== ''): ?>
            <p class="impact">Impact: <?= e($project['impact']) ?></p>
          <?php endif; ?>

          <?php if ($project['github_url'] !== '' || $project['live_url'] !== ''): ?>
            <div class="btn-row">
              <?php if ($project['github_url'] !== ''): ?>
                <a class="btn ghost small" href="<?= e_url($project['github_url']) ?>" target="_blank" rel="noopener">
                  <i class="fa-brands fa-github"></i> Source
                </a>
              <?php endif; ?>
              <?php if ($project['live_url'] !== ''): ?>
                <a class="btn primary small" href="<?= e_url($project['live_url']) ?>" target="_blank" rel="noopener">
                  <i class="fa-solid fa-arrow-up-right-from-square"></i> Live
                </a>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
