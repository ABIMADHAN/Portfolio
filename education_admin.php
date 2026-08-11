<?php
/** Admin list of education entries. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$rows        = get_education();
$adminTitle  = 'Education';
$activeAdmin = 'education_admin.php';

require __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= count($rows) ?> entr<?= count($rows) === 1 ? 'y' : 'ies' ?></h2>
    <a class="btn primary small" href="add_education.php"><i class="fa-solid fa-plus"></i> Add education</a>
  </div>

  <?php if (!$rows): ?>
    <p class="empty-note">No education entries yet.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr><th>Order</th><th>Degree</th><th>Institution</th><th>Years</th><th class="right">Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= (int) $row['sort_order'] ?></td>
              <td>
                <strong><?= e($row['degree']) ?></strong><br>
                <span class="muted-line"><?= e($row['field']) ?></span>
              </td>
              <td><?= e($row['institution']) ?></td>
              <td><?= e(trim($row['start_year'] . ($row['end_year'] !== '' ? ' - ' . $row['end_year'] : ''))) ?></td>
              <td class="right nowrap">
                <a class="btn ghost small" href="edit_education.php?id=<?= (int) $row['id'] ?>">
                  <i class="fa-solid fa-pen"></i> Edit
                </a>
                <form class="inline-form" method="post" action="delete_education.php"
                      data-confirm="Delete this education entry?">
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
