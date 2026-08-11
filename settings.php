<?php
/**
 * Site content editor: every text block on the public pages, plus the profile
 * photo and resume file.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

/**
 * The editable fields, grouped into the tabs shown on the page.
 * Each entry is key => [label, type, hint]. Type is text, textarea or lines.
 */
$groups = [
    'Site identity' => [
        'brand_mark'       => ['Brand mark', 'text', 'Two letters shown in the logo badge.'],
        'brand_name'       => ['Brand name', 'text', ''],
        'full_name'        => ['Full name', 'text', ''],
        'role_title'       => ['Role', 'text', ''],
        'site_title'       => ['Browser title', 'text', ''],
        'meta_description' => ['Meta description', 'textarea', 'Shown in search results.'],
        'email'            => ['Email', 'text', ''],
        'phone'            => ['Phone', 'text', ''],
        'location'         => ['Location', 'text', ''],
        'github_url'       => ['GitHub URL', 'text', ''],
        'linkedin_url'     => ['LinkedIn URL', 'text', ''],
        'footer_text'      => ['Footer text', 'text', 'HTML entities such as &amp;copy; are allowed.'],
    ],

    'Hero section' => [
        'hero_kicker'            => ['Kicker', 'text', ''],
        'hero_heading_before'    => ['Heading (before highlight)', 'text', ''],
        'hero_heading_highlight' => ['Heading (highlighted)', 'text', ''],
        'hero_heading_after'     => ['Heading (after highlight)', 'text', ''],
        'hero_typing_words'      => ['Typing phrases', 'lines', 'One phrase per line.'],
        'hero_intro'             => ['Intro paragraph', 'textarea', ''],
        'hero_metrics'           => ['Metrics', 'lines', 'One per line as value|suffix|label, e.g. 12|+|Projects Delivered'],
    ],

    'Section headings' => [
        'skills_title'            => ['Skills title', 'text', ''],
        'skills_subtitle'         => ['Skills subtitle', 'textarea', ''],
        'projects_home_title'     => ['Home projects title', 'text', ''],
        'projects_home_subtitle'  => ['Home projects subtitle', 'textarea', ''],
        'projects_page_title'     => ['Projects page title', 'text', ''],
        'projects_page_subtitle'  => ['Projects page subtitle', 'textarea', ''],
        'experience_title'        => ['Experience title', 'text', ''],
        'experience_subtitle'     => ['Experience subtitle', 'textarea', ''],
        'education_title'         => ['Education title', 'text', ''],
        'education_subtitle'      => ['Education subtitle', 'textarea', ''],
        'certifications_title'    => ['Certifications title', 'text', ''],
        'certifications_subtitle' => ['Certifications subtitle', 'textarea', ''],
    ],

    'Cloud architecture' => [
        'cloud_title'           => ['Title', 'text', ''],
        'cloud_subtitle'        => ['Subtitle', 'textarea', ''],
        'cloud_project_title'   => ['Project title', 'text', ''],
        'cloud_project_summary' => ['Project summary', 'textarea', ''],
        'cloud_items'           => ['Architecture items', 'lines', 'One service per line.'],
    ],

    'About page' => [
        'about_title'                => ['Title', 'text', ''],
        'about_subtitle'             => ['Subtitle', 'textarea', ''],
        'about_summary_heading'      => ['Summary heading', 'text', ''],
        'about_professional_summary' => ['Professional summary', 'textarea', ''],
        'about_objective_heading'    => ['Objective heading', 'text', ''],
        'about_career_objective'     => ['Career objective', 'textarea', ''],
        'about_timeline_title'       => ['Timeline title', 'text', 'The timeline itself is built from your Experience entries.'],
        'about_achievements_title'   => ['Achievements title', 'text', ''],
        'about_achievements'         => ['Achievements', 'lines', 'One per line.'],
    ],

    'Resume block' => [
        'resume_title'   => ['Title', 'text', ''],
        'resume_heading' => ['Heading', 'text', ''],
        'resume_summary' => ['Summary', 'textarea', ''],
        'resume_bullets' => ['Bullets', 'lines', 'One per line.'],
    ],

    'Contact page' => [
        'contact_title'          => ['Title', 'text', ''],
        'contact_subtitle'       => ['Subtitle', 'textarea', ''],
        'contact_linkedin_label' => ['LinkedIn label', 'text', ''],
        'contact_github_label'   => ['GitHub label', 'text', ''],
        'contact_resume_title'   => ['Resume preview title', 'text', ''],
        'contact_resume_summary' => ['Resume preview summary', 'textarea', ''],
        'contact_resume_bullets' => ['Resume preview bullets', 'lines', 'One per line.'],
    ],
];

$error = '';

if (is_post()) {
    require_csrf('settings.php');

    $updates = [];
    foreach ($groups as $fields) {
        foreach ($fields as $key => [$label, $type, $hint]) {
            if (!array_key_exists($key, $_POST)) {
                continue;
            }
            // Lines fields keep their newlines; everything else is trimmed flat.
            $updates[$key] = $type === 'text'
                ? post_str($key)
                : trim((string) $_POST[$key]);
        }
    }

    // Sits outside $groups because it belongs to the assets panel.
    $updates['profile_alt'] = post_str('profile_alt');

    try {
        $photo = save_upload('profile_image', 'profile', 'image', 'profile');
        if ($photo !== null) {
            delete_upload(setting('profile_image'));
            $updates['profile_image'] = $photo;
        }

        $resume = save_upload('resume_file', 'profile', 'file', 'resume');
        if ($resume !== null) {
            delete_upload(setting('resume_file'));
            $updates['resume_file'] = $resume;
        }
    } catch (RuntimeException $e) {
        $error = $e->getMessage();
    }

    if ($error === '') {
        save_settings($updates);
        set_flash('Site content saved.');
        redirect('settings.php');
    }
}

$adminTitle  = 'Site Content';
$activeAdmin = 'settings.php';

require __DIR__ . '/admin_header.php';
?>

<?php if ($error !== ''): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" action="settings.php" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="panel form-panel">
    <div class="panel-head"><h2>Profile assets</h2></div>

    <div class="form-grid">
      <div class="field">
        <label for="profile_image">Profile photo</label>
        <input class="input" id="profile_image" name="profile_image" type="file" accept="image/*">
        <p class="hint">JPG, PNG, WEBP or GIF up to 4 MB. Saved to uploads/profile/.</p>
        <?php if (setting('profile_image') !== ''): ?>
          <div class="current-file">
            <img src="<?= e_url(setting('profile_image')) ?>" alt="Current profile photo">
            <span class="muted-line"><?= e(setting('profile_image')) ?></span>
          </div>
        <?php endif; ?>
      </div>

      <div class="field">
        <label for="resume_file">Resume file</label>
        <input class="input" id="resume_file" name="resume_file" type="file" accept=".pdf,.doc,.docx">
        <p class="hint">PDF, DOC or DOCX up to 10 MB. Saved to uploads/profile/.</p>
        <?php if (setting('resume_file') !== ''): ?>
          <div class="current-file">
            <i class="fa-solid fa-file-pdf big-icon"></i>
            <a class="muted-line" href="<?= e_url(setting('resume_file')) ?>" target="_blank" rel="noopener">
              <?= e(setting('resume_file')) ?>
            </a>
          </div>
        <?php endif; ?>
      </div>

      <div class="field span-2">
        <label for="profile_alt">Profile photo alt text</label>
        <input class="input" id="profile_alt" name="profile_alt" type="text"
               value="<?= e(setting('profile_alt')) ?>" maxlength="190">
      </div>
    </div>
  </div>

  <?php foreach ($groups as $groupName => $fields): ?>
    <div class="panel form-panel">
      <div class="panel-head"><h2><?= e($groupName) ?></h2></div>

      <div class="form-grid">
        <?php foreach ($fields as $key => [$label, $type, $hint]): ?>
          <div class="field <?= $type === 'text' ? '' : 'span-2' ?>">
            <label for="f_<?= e($key) ?>"><?= e($label) ?></label>

            <?php if ($type === 'text'): ?>
              <input class="input" id="f_<?= e($key) ?>" name="<?= e($key) ?>" type="text"
                     value="<?= e(setting($key)) ?>">
            <?php else: ?>
              <textarea id="f_<?= e($key) ?>" name="<?= e($key) ?>"
                        rows="<?= $type === 'lines' ? 5 : 3 ?>"><?= e(setting($key)) ?></textarea>
            <?php endif; ?>

            <?php if ($hint !== ''): ?>
              <p class="hint"><?= $hint ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="form-actions sticky">
    <button class="btn primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save all content</button>
    <a class="btn ghost" href="dashboard.php">Cancel</a>
  </div>
</form>

<?php require __DIR__ . '/admin_footer.php'; ?>
