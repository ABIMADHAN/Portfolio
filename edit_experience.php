<?php
/** Update an experience entry. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$editId  = get_id();
$current = $editId > 0 ? fetch_one('SELECT * FROM experience WHERE id = ?', [$editId]) : null;

if (!$current) {
    set_flash('That experience entry no longer exists.', 'error');
    redirect('experience_admin.php');
}

$error = '';
$item  = $current;

if (is_post()) {
    require_csrf('edit_experience.php?id=' . $editId);

    $item = [
        'role'        => post_str('role'),
        'company'     => post_str('company'),
        'location'    => post_str('location'),
        'start_date'  => post_str('start_date'),
        'end_date'    => post_str('end_date'),
        'is_current'  => post_bool('is_current'),
        'description' => post_str('description'),
        'sort_order'  => post_int('sort_order', 0, 0, 9999),
    ];

    if ($item['role'] === '') {
        $error = 'Role is required.';
    } else {
        q(
            'UPDATE experience SET role = ?, company = ?, location = ?, start_date = ?,
                    end_date = ?, is_current = ?, description = ?, sort_order = ?
             WHERE id = ?',
            array_merge(array_values($item), [$editId])
        );

        set_flash('Experience updated.');
        redirect('experience_admin.php');
    }
}

$adminTitle  = 'Edit Experience';
$activeAdmin = 'experience_admin.php';
$formAction  = 'edit_experience.php?id=' . $editId;
$submitLabel = 'Save changes';

require __DIR__ . '/admin_header.php';
require __DIR__ . '/experience_form.php';
require __DIR__ . '/admin_footer.php';
