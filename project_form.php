<?php
/**
 * Shared project form markup for add_project.php and edit_project.php.
 * Expects $project, $error, $formAction, $submitLabel and optionally $editId.
 */

declare(strict_types=1);

$editId = $editId ?? 0;
?>

<?php if ($error !== ''): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php endif; ?>

<form class="panel form-panel" method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <?php if ($editId > 0): ?>
    <input type="hidden" name="id" value="<?= (int) $editId ?>">
  <?php endif; ?>

  <div class="form-grid">
    <div class="field span-2">
      <label for="title">Title <span class="req">*</span></label>
      <input class="input" id="title" name="title" type="text"
             value="<?= e($project['title']) ?>" required maxlength="190">
    </div>

    <div class="field">
      <label for="category">Category</label>
      <input class="input" id="category" name="category" type="text"
             value="<?= e($project['category']) ?>" maxlength="60"
             placeholder="cloud, frontend, backend...">
      <p class="hint">Lower-case single word. Drives the filter buttons on the projects page.</p>
    </div>

    <div class="field">
      <label for="sort_order">Sort order</label>
      <input class="input" id="sort_order" name="sort_order" type="number"
             value="<?= (int) $project['sort_order'] ?>" min="0" max="9999">
    </div>

    <div class="field span-2">
      <label for="summary">Summary</label>
      <textarea id="summary" name="summary" rows="3"><?= e($project['summary']) ?></textarea>
    </div>

    <div class="field span-2">
      <label for="tags">Tags</label>
      <input class="input" id="tags" name="tags" type="text"
             value="<?= e($project['tags']) ?>" maxlength="500"
             placeholder="AWS Lambda, PostgreSQL, FastAPI">
      <p class="hint">Comma separated.</p>
    </div>

    <div class="field span-2">
      <label for="features">Key features</label>
      <textarea id="features" name="features" rows="2"><?= e($project['features']) ?></textarea>
    </div>

    <div class="field">
      <label for="challenge">Challenge</label>
      <textarea id="challenge" name="challenge" rows="3"><?= e($project['challenge']) ?></textarea>
    </div>

    <div class="field">
      <label for="solution">Solution</label>
      <textarea id="solution" name="solution" rows="3"><?= e($project['solution']) ?></textarea>
    </div>

    <div class="field">
      <label for="architecture">Architecture</label>
      <textarea id="architecture" name="architecture" rows="3"><?= e($project['architecture']) ?></textarea>
    </div>

    <div class="field">
      <label for="impact">Impact</label>
      <textarea id="impact" name="impact" rows="3"><?= e($project['impact']) ?></textarea>
    </div>

    <div class="field">
      <label for="github_url">GitHub URL</label>
      <input class="input" id="github_url" name="github_url" type="url"
             value="<?= e($project['github_url']) ?>" maxlength="255">
    </div>

    <div class="field">
      <label for="live_url">Live URL</label>
      <input class="input" id="live_url" name="live_url" type="text"
             value="<?= e($project['live_url']) ?>" maxlength="255">
    </div>

    <div class="field span-2">
      <label for="image">Cover image</label>
      <input class="input" id="image" name="image" type="file" accept="image/*">
      <p class="hint">JPG, PNG, WEBP or GIF up to 4 MB. Saved to uploads/projects/.</p>

      <?php if ($project['image'] !== ''): ?>
        <div class="current-file">
          <img src="<?= e_url($project['image']) ?>" alt="Current cover">
          <div>
            <span class="muted-line"><?= e($project['image']) ?></span>
            <label class="check">
              <input type="checkbox" name="remove_image" value="1"> Remove this image
            </label>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <div class="field span-2">
      <label class="check">
        <input type="checkbox" name="featured" value="1" <?= (int) $project['featured'] === 1 ? 'checked' : '' ?>>
        Show on the home page
      </label>
    </div>
  </div>

  <div class="form-actions">
    <button class="btn primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> <?= e($submitLabel) ?></button>
    <a class="btn ghost" href="projects_admin.php">Cancel</a>
  </div>
</form>
