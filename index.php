<?php
/** Home page: hero, skills, featured projects, cloud architecture, resume. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle       = setting('site_title');
$pageDescription = setting('meta_description');
$activePage      = 'index.php';

$skills        = array_slice(get_skills(), 0, 6);
$projects      = get_projects(true);
$certifications = array_slice(get_certifications(), 0, 3);
$metrics       = setting_list('hero_metrics');

require __DIR__ . '/header.php';
?>

<section class="section hero" id="home">
  <div class="container hero-grid">
    <div class="reveal slide-left">
      <span class="kicker"><?= e(setting('hero_kicker')) ?></span>
      <h1>
        <span><?= e(setting('hero_heading_before')) ?></span>
        <span class="gradient-text"><?= e(setting('hero_heading_highlight')) ?></span>
        <span><?= e(setting('hero_heading_after')) ?></span>
      </h1>
      <p class="type-line" data-typing
         data-words="<?= e(implode('|', setting_list('hero_typing_words'))) ?>"></p>
      <p><?= e(setting('hero_intro')) ?></p>

      <div class="btn-row">
        <a class="btn primary" href="projects.php"><i class="fa-solid fa-code"></i> Explore Projects</a>
        <a class="btn ghost" href="contact.php"><i class="fa-solid fa-paper-plane"></i> Contact Me</a>
        <?php if (setting('resume_file') !== ''): ?>
          <a class="btn ghost" href="<?= e_url(setting('resume_file')) ?>" download>
            <i class="fa-solid fa-file-arrow-down"></i> Download Resume
          </a>
        <?php endif; ?>
      </div>

      <?php if ($metrics): ?>
        <div class="hero-meta">
          <?php foreach ($metrics as $line): ?>
            <?php
              // Stored as "value|suffix|label" per line.
              $parts  = array_pad(explode('|', $line), 3, '');
              $value  = (int) trim($parts[0]);
              $suffix = trim($parts[1]);
              $label  = trim($parts[2]);
            ?>
            <div class="metric">
              <strong data-count="<?= $value ?>" data-suffix="<?= e($suffix) ?>">0<?= e($suffix) ?></strong>
              <span><?= e($label) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="profile-wrap reveal slide-right float" data-parallax="0.05">
      <div class="profile-glow" aria-hidden="true"></div>
      <article class="profile-card" data-tilt>
        <img src="<?= e_url(setting('profile_image')) ?>"
             alt="<?= e(setting('profile_alt')) ?>"
             loading="eager" decoding="async" width="640" height="640">
        <div class="social-row" aria-label="Social links">
          <?php if (setting('github_url') !== ''): ?>
            <a class="social-link" href="<?= e_url(setting('github_url')) ?>" target="_blank"
               rel="noopener" aria-label="GitHub profile"><i class="fa-brands fa-github"></i></a>
          <?php endif; ?>
          <?php if (setting('linkedin_url') !== ''): ?>
            <a class="social-link" href="<?= e_url(setting('linkedin_url')) ?>" target="_blank"
               rel="noopener" aria-label="LinkedIn profile"><i class="fa-brands fa-linkedin-in"></i></a>
          <?php endif; ?>
          <?php if (setting('email') !== ''): ?>
            <a class="social-link" href="mailto:<?= e(setting('email')) ?>"
               aria-label="Send email"><i class="fa-solid fa-envelope"></i></a>
          <?php endif; ?>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section" id="skills">
  <div class="container">
    <h2 class="section-title reveal"><?= e(setting('skills_title')) ?></h2>
    <p class="section-subtitle reveal"><?= e(setting('skills_subtitle')) ?></p>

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

    <div class="btn-row center">
      <a class="btn ghost" href="skills.php">View all skills</a>
    </div>
  </div>
</section>

<section class="section" id="projects">
  <div class="container">
    <h2 class="section-title reveal"><?= e(setting('projects_home_title')) ?></h2>
    <p class="section-subtitle reveal"><?= e(setting('projects_home_subtitle')) ?></p>

    <div class="projects-grid">
      <?php if (!$projects): ?>
        <p class="empty-note">No featured projects yet.</p>
      <?php endif; ?>

      <?php foreach ($projects as $project): ?>
        <article class="card project-card reveal" data-project-category="<?= e($project['category']) ?>" data-tilt>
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

          <?php if ((string) $project['impact'] !== ''): ?>
            <p class="impact">Impact: <?= e($project['impact']) ?></p>
          <?php endif; ?>

          <div class="btn-row">
            <a class="btn ghost small" href="projects.php#project-<?= (int) $project['id'] ?>">Details</a>
            <?php if ($project['github_url'] !== ''): ?>
              <a class="btn ghost small" href="<?= e_url($project['github_url']) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-github"></i> Code
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="cloud">
  <div class="container">
    <h2 class="section-title reveal"><?= e(setting('cloud_title')) ?></h2>
    <p class="section-subtitle reveal"><?= e(setting('cloud_subtitle')) ?></p>

    <div class="aws-highlight reveal scale">
      <h3><?= e(setting('cloud_project_title')) ?></h3>
      <p><?= e(setting('cloud_project_summary')) ?></p>
      <div class="arch-grid">
        <?php foreach (setting_list('cloud_items') as $item): ?>
          <div class="arch-item"><?= e($item) ?></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section" id="certifications">
  <div class="container">
    <h2 class="section-title reveal"><?= e(setting('certifications_title')) ?></h2>
    <p class="section-subtitle reveal"><?= e(setting('certifications_subtitle')) ?></p>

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
        </article>
      <?php endforeach; ?>
    </div>

    <div class="btn-row center" style="margin-top: 24px;">
      <a class="btn ghost" href="certifications.php">View all certifications</a>
    </div>
  </div>
</section>

<section class="section" id="resume">
  <div class="container">
    <h2 class="section-title reveal"><?= e(setting('resume_title')) ?></h2>
    <div class="resume-preview reveal">
      <h3><?= e(setting('resume_heading')) ?></h3>
      <p><?= e(setting('resume_summary')) ?></p>
      <ul>
        <?php foreach (setting_list('resume_bullets') as $bullet): ?>
          <li><?= e($bullet) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if (setting('resume_file') !== ''): ?>
        <a class="btn primary" href="<?= e_url(setting('resume_file')) ?>" download>
          <i class="fa-solid fa-file-arrow-down"></i> Download Full Resume
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
