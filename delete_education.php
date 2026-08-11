<?php
/** Delete an education entry. POST only. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

if (!is_post()) {
    redirect('education_admin.php');
}

require_csrf('education_admin.php');

$id = post_int('id');
if ($id > 0 && q('DELETE FROM education WHERE id = ?', [$id])->rowCount() > 0) {
    set_flash('Education entry deleted.');
} else {
    set_flash('That education entry no longer exists.', 'error');
}

redirect('education_admin.php');
