<?php
/**
 * Shared skill form for add_skill.php and edit_skill.php.
 * Expects $skill, $error, $formAction, $submitLabel and optionally $editId.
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
      <label for="name">Skill name <span class="req">*</span></label>
      <input class="input" id="name" name="name" type="text"
             value="<?= e($skill['name']) ?>" required maxlength="120">
    </div>

    <div class="field">
      <label for="category">Category</label>
      <input class="input" id="category" name="category" type="text"
             value="<?= e($skill['category']) ?>" maxlength="60" placeholder="Core, Cloud, Data...">
      <p class="hint">Skills are grouped by this label on the public skills page.</p>
    </div>

    <div class="field span-2">
      <label for="description">Description</label>
      <input class="input" id="description" name="description" type="text"
             value="<?= e($skill['description']) ?>" maxlength="255"
             placeholder="JavaScript, Python, SQL">
    </div>

    <div class="field">
      <label for="percent">Proficiency (<span data-range-out><?= (int) $skill['percent'] ?></span>%)</label>
      <input id="percent" name="percent" type="range" min="0" max="100"
             value="<?= (int) $skill['percent'] ?>" data-range>
    </div>

    <div class="field">
      <label for="sort_order">Sort order</label>
      <input class="input" id="sort_order" name="sort_order" type="number"
             value="<?= (int) $skill['sort_order'] ?>" min="0" max="9999">
    </div>
  </div>

  <div class="form-actions">
    <button class="btn primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> <?= e($submitLabel) ?></button>
    <a class="btn ghost" href="skills_admin.php">Cancel</a>
  </div>
</form>
