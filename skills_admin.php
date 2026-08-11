<?php
/** Admin list of skills. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$skills      = get_skills();
$adminTitle  = 'Skills';
$activeAdmin = 'skills_admin.php';

require __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= count($skills) ?> skill<?= count($skills) === 1 ? '' : 's' ?></h2>
    <a class="btn primary small" href="add_skill.php"><i class="fa-solid fa-plus"></i> Add skill</a>
  </div>

  <?php if (!$skills): ?>
    <p class="empty-note">No skills yet. Add your first one.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr><th>Order</th><th>Skill</th><th>Category</th><th>Level</th><th class="right">Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($skills as $skill): ?>
            <tr>
              <td><?= (int) $skill['sort_order'] ?></td>
              <td>
                <strong><?= e($skill['name']) ?></strong><br>
                <span class="muted-line"><?= e(excerpt($skill['description'], 70)) ?></span>
              </td>
              <td><span class="tag"><?= e($skill['category']) ?></span></td>
              <td>
                <div class="mini-bar"><span style="width: <?= (int) $skill['percent'] ?>%"></span></div>
                <span class="muted-line"><?= (int) $skill['percent'] ?>%</span>
              </td>
              <td class="right nowrap">
                <a class="btn ghost small" href="edit_skill.php?id=<?= (int) $skill['id'] ?>">
                  <i class="fa-solid fa-pen"></i> Edit
                </a>
                <form class="inline-form" method="post" action="delete_skill.php"
                      data-confirm="Delete this skill?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $skill['id'] ?>">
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
