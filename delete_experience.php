<?php
/** Delete an experience entry. POST only. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

if (!is_post()) {
    redirect('experience_admin.php');
}

require_csrf('experience_admin.php');

$id = post_int('id');
if ($id > 0 && q('DELETE FROM experience WHERE id = ?', [$id])->rowCount() > 0) {
    set_flash('Experience deleted.');
} else {
    set_flash('That experience entry no longer exists.', 'error');
}

redirect('experience_admin.php');
