<?php
/** Delete a certification and its image. POST only. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

if (!is_post()) {
    redirect('certifications_admin.php');
}

require_csrf('certifications_admin.php');

$id   = post_int('id');
$item = $id > 0 ? fetch_one('SELECT * FROM certifications WHERE id = ?', [$id]) : null;

if (!$item) {
    set_flash('That certification no longer exists.', 'error');
    redirect('certifications_admin.php');
}

delete_upload($item['image']);
q('DELETE FROM certifications WHERE id = ?', [$id]);

set_flash('Certification deleted.');
redirect('certifications_admin.php');
