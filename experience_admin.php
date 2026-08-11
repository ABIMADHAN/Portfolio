<?php
/** Admin list of experience entries. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$rows        = get_experience();
$adminTitle  = 'Experience';
$activeAdmin = 'experience_admin.php';

require __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= count($rows) ?> entr<?= count($rows) === 1 ? 'y' : 'ies' ?></h2>
    <a class="btn primary small" href="add_experience.php"><i class="fa-solid fa-plus"></i> Add experience</a>
  </div>

  <?php if (!$rows): ?>
    <p class="empty-note">No experience entries yet.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr><th>Order</th><th>Role</th><th>Company</th><th>Period</th><th class="right">Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= (int) $row['sort_order'] ?></td>
              <td>
                <strong><?= e($row['role']) ?></strong><br>
                <span class="muted-line"><?= e(excerpt($row['description'], 80)) ?></span>
              </td>
              <td>
                <?= e($row['company']) ?><br>
                <span class="muted-line"><?= e($row['location']) ?></span>
              </td>
              <td>
                <?= e(period_label($row)) ?>
                <?php if ((int) $row['is_current'] === 1): ?>
                  <span class="tag ok">Current</span>
                <?php endif; ?>
              </td>
              <td class="right nowrap">
                <a class="btn ghost small" href="edit_experience.php?id=<?= (int) $row['id'] ?>">
                  <i class="fa-solid fa-pen"></i> Edit
                </a>
                <form class="inline-form" method="post" action="delete_experience.php"
                      data-confirm="Delete this experience entry?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                  <button class="btn danger small" type="submit"><i class="fa-solid fa-trash"></i> Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/admin_footer.php'; ?>
