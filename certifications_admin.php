<?php
/** Admin list of certifications. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$rows        = get_certifications();
$adminTitle  = 'Certifications';
$activeAdmin = 'certifications_admin.php';

require __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= count($rows) ?> certification<?= count($rows) === 1 ? '' : 's' ?></h2>
    <a class="btn primary small" href="add_certification.php"><i class="fa-solid fa-plus"></i> Add certification</a>
  </div>

  <?php if (!$rows): ?>
    <p class="empty-note">No certifications yet.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr><th>Order</th><th>Certificate</th><th>Issuer</th><th>Date</th><th>File</th><th class="right">Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= (int) $row['sort_order'] ?></td>
              <td>
                <strong><?= e($row['title']) ?></strong><br>
                <span class="muted-line"><?= e(excerpt($row['description'], 70)) ?></span>
              </td>
              <td><?= e($row['issuer']) ?></td>
              <td><?= e($row['issue_date']) ?></td>
              <td>
                <?php if ($row['image'] !== ''): ?>
                  <a class="tag ok" href="<?= e_url($row['image']) ?>" target="_blank" rel="noopener">View</a>
                <?php else: ?>
                  <span class="muted-line">-</span>
                <?php endif; ?>
              </td>
              <td class="right nowrap">
                <a class="btn ghost small" href="edit_certification.php?id=<?= (int) $row['id'] ?>">
                  <i class="fa-solid fa-pen"></i> Edit
                </a>
                <form class="inline-form" method="post" action="delete_certification.php"
                      data-confirm="Delete this certification?">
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
