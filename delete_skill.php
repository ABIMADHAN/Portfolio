<?php
/** Delete a skill. POST only. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

if (!is_post()) {
    redirect('skills_admin.php');
}

require_csrf('skills_admin.php');

$id = post_int('id');
if ($id > 0 && q('DELETE FROM skills WHERE id = ?', [$id])->rowCount() > 0) {
    set_flash('Skill deleted.');
} else {
    set_flash('That skill no longer exists.', 'error');
}

redirect('skills_admin.php');
