<?php
/**
 * Shared certification form for add_certification.php and edit_certification.php.
 * Expects $item, $error, $formAction, $submitLabel and optionally $editId.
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
      <label for="title">Certificate title <span class="req">*</span></label>
      <input class="input" id="title" name="title" type="text"
             value="<?= e($item['title']) ?>" required maxlength="190">
    </div>

    <div class="field">
      <label for="issuer">Issuing organisation</label>
      <input class="input" id="issuer" name="issuer" type="text"
             value="<?= e($item['issuer']) ?>" maxlength="190">
    </div>

    <div class="field">
      <label for="issue_date">Issue date</label>
      <input class="input" id="issue_date" name="issue_date" type="text"
             value="<?= e($item['issue_date']) ?>" maxlength="40" placeholder="2025 or Mar 2025">
    </div>

    <div class="field">
      <label for="credential_url">Credential URL</label>
      <input class="input" id="credential_url" name="credential_url" type="url"
             value="<?= e($item['credential_url']) ?>" maxlength="255">
    </div>

    <div class="field">
      <label for="sort_order">Sort order</label>
      <input class="input" id="sort_order" name="sort_order" type="number"
             value="<?= (int) $item['sort_order'] ?>" min="0" max="9999">
    </div>

    <div class="field span-2">
      <label for="description">Description</label>
      <textarea id="description" name="description" rows="3"><?= e($item['description']) ?></textarea>
    </div>

    <div class="field span-2">
      <label for="image">Certificate file (Image or PDF)</label>
      <input class="input" id="image" name="image" type="file" accept="image/*,.pdf">
      <p class="hint">JPG, PNG, WEBP, GIF or PDF up to 10 MB. Saved to uploads/certificates/.</p>

      <?php if ($item['image'] !== ''): ?>
        <div class="current-file">
          <?php if (str_ends_with(strtolower($item['image']), '.pdf')): ?>
            <div style="font-size: 2rem; color: var(--primary); display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; background: rgba(0,0,0,0.05); border-radius: 8px;">
              <i class="fa-solid fa-file-pdf"></i>
            </div>
          <?php else: ?>
            <img src="<?= e_url($item['image']) ?>" alt="Current certificate">
          <?php endif; ?>
          <div>
            <span class="muted-line"><?= e($item['image']) ?></span><br>
            <a href="<?= e_url($item['image']) ?>" target="_blank" rel="noopener" class="btn ghost small" style="margin-top: 4px;">View file</a>
            <label class="check" style="margin-top: 6px;">
              <input type="checkbox" name="remove_image" value="1"> Remove this file
            </label>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="form-actions">
    <button class="btn primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> <?= e($submitLabel) ?></button>
    <a class="btn ghost" href="certifications_admin.php">Cancel</a>
  </div>
</form>
