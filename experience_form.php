<?php
/**
 * Shared experience form for add_experience.php and edit_experience.php.
 * Expects $item, $error, $formAction, $submitLabel and optionally $editId.
 */

declare(strict_types=1);

$editId = $editId ?? 0;
?>

<?php if ($error !== ''): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php endif; ?>

<form class="panel form-panel" method="post" action="<?= e($formAction) ?>">
  <?= csrf_field() ?>
  <?php if ($editId > 0): ?>
    <input type="hidden" name="id" value="<?= (int) $editId ?>">
  <?php endif; ?>

  <div class="form-grid">
    <div class="field">
      <label for="role">Role / title <span class="req">*</span></label>
      <input class="input" id="role" name="role" type="text"
             value="<?= e($item['role']) ?>" required maxlength="190">
    </div>

    <div class="field">
      <label for="company">Company / organisation</label>
      <input class="input" id="company" name="company" type="text"
             value="<?= e($item['company']) ?>" maxlength="190">
    </div>

    <div class="field">
      <label for="location">Location</label>
      <input class="input" id="location" name="location" type="text"
             value="<?= e($item['location']) ?>" maxlength="190">
    </div>

    <div class="field">
      <label for="sort_order">Sort order</label>
      <input class="input" id="sort_order" name="sort_order" type="number"
             value="<?= (int) $item['sort_order'] ?>" min="0" max="9999">
    </div>

    <div class="field">
      <label for="start_date">Start</label>
      <input class="input" id="start_date" name="start_date" type="text"
             value="<?= e($item['start_date']) ?>" maxlength="40" placeholder="2024 or Jan 2024">
    </div>

    <div class="field">
      <label for="end_date">End</label>
      <input class="input" id="end_date" name="end_date" type="text"
             value="<?= e($item['end_date']) ?>" maxlength="40" placeholder="2025 or Mar 2025">
      <p class="hint">Leave blank when this is your current role.</p>
    </div>

    <div class="field span-2">
      <label class="check">
        <input type="checkbox" name="is_current" value="1" <?= (int) $item['is_current'] === 1 ? 'checked' : '' ?>>
        This is my current role (shows "Present")
      </label>
    </div>

    <div class="field span-2">
      <label for="description">Description</label>
      <textarea id="description" name="description" rows="5"><?= e($item['description']) ?></textarea>
    </div>
  </div>

  <div class="form-actions">
    <button class="btn primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> <?= e($submitLabel) ?></button>
    <a class="btn ghost" href="experience_admin.php">Cancel</a>
  </div>
</form>
