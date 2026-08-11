<?php
/** Admin list of projects. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$projects    = get_projects();
$adminTitle  = 'Projects';
$activeAdmin = 'projects_admin.php';

require __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= count($projects) ?> project<?= count($projects) === 1 ? '' : 's' ?></h2>
    <a class="btn primary small" href="add_project.php"><i class="fa-solid fa-plus"></i> Add project</a>
  </div>

  <?php if (!$projects): ?>
    <p class="empty-note">No projects yet. Add your first one.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Order</th><th>Project</th><th>Category</th><th>Tags</th>
            <th>Featured</th><th class="right">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($projects as $project): ?>
            <tr>
              <td><?= (int) $project['sort_order'] ?></td>
              <td>
                <strong><?= e($project['title']) ?></strong><br>
                <span class="muted-line"><?= e(excerpt($project['summary'], 80)) ?></span>
              </td>
              <td><span class="tag"><?= e($project['category']) ?></span></td>
              <td><span class="muted-line"><?= e(excerpt($project['tags'], 50)) ?></span></td>
              <td>
                <?php if ((int) $project['featured'] === 1): ?>
                  <span class="tag ok">Yes</span>
                <?php else: ?>
                  <span class="muted-line">No</span>
                <?php endif; ?>
              </td>
              <td class="right nowrap">
                <a class="btn ghost small" href="edit_project.php?id=<?= (int) $project['id'] ?>">
                  <i class="fa-solid fa-pen"></i> Edit
                </a>
                <form class="inline-form" method="post" action="delete_project.php"
                      data-confirm="Delete this project? This cannot be undone.">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $project['id'] ?>">
                  <button class="btn danger small" type="submit">
                    <i class="fa-solid fa-trash"></i> Delete
                  </button>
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
