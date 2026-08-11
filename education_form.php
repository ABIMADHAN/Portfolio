<?php
/**
 * Shared education form for add_education.php and edit_education.php.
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
    <div class="field span-2">
      <label for="degree">Degree / qualification <span class="req">*</span></label>
      <input class="input" id="degree" name="degree" type="text"
             value="<?= e($item['degree']) ?>" required maxlength="190">
    </div>

    <div class="field">
      <label for="institution">Institution</label>
      <input class="input" id="institution" name="institution" type="text"
             value="<?= e($item['institution']) ?>" maxlength="190">
    </div>

    <div class="field">
      <label for="field">Field of study</label>
      <input class="input" id="field" name="field" type="text"
             value="<?= e($item['field']) ?>" maxlength="190">
    </div>

    <div class="field">
      <label for="start_year">Start year</label>
      <input class="input" id="start_year" name="start_year" type="text"
             value="<?= e($item['start_year']) ?>" maxlength="20">
    </div>

    <div class="field">
      <label for="end_year">End year</label>
      <input class="input" id="end_year" name="end_year" type="text"
             value="<?= e($item['end_year']) ?>" maxlength="20">
    </div>

    <div class="field">
      <label for="grade">Grade / CGPA</label>
      <input class="input" id="grade" name="grade" type="text"
             value="<?= e($item['grade']) ?>" maxlength="80">
    </div>

    <div class="field">
      <label for="sort_order">Sort order</label>
      <input class="input" id="sort_order" name="sort_order" type="number"
             value="<?= (int) $item['sort_order'] ?>" min="0" max="9999">
    </div>

    <div class="field span-2">
      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4"><?= e($item['description']) ?></textarea>
    </div>
  </div>

  <div class="form-actions">
    <button class="btn primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> <?= e($submitLabel) ?></button>
    <a class="btn ghost" href="education_admin.php">Cancel</a>
  </div>
</form>
