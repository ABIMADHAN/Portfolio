<?php
/** Delete a project and its cover image. POST only. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

if (!is_post()) {
    redirect('projects_admin.php');
}

require_csrf('projects_admin.php');

$id      = post_int('id');
$project = $id > 0 ? get_project($id) : null;

if (!$project) {
    set_flash('That project no longer exists.', 'error');
    redirect('projects_admin.php');
}

delete_upload($project['image']);
q('DELETE FROM projects WHERE id = ?', [$id]);

set_flash('Project deleted.');
redirect('projects_admin.php');
