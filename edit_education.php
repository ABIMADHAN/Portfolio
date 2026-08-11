<?php
/** Update an education entry. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$editId  = get_id();
$current = $editId > 0 ? fetch_one('SELECT * FROM education WHERE id = ?', [$editId]) : null;

if (!$current) {
    set_flash('That education entry no longer exists.', 'error');
    redirect('education_admin.php');
}

$error = '';
$item  = $current;

if (is_post()) {
    require_csrf('edit_education.php?id=' . $editId);

    $item = [
        'degree'      => post_str('degree'),
        'institution' => post_str('institution'),
        'field'       => post_str('field'),
        'start_year'  => post_str('start_year'),
        'end_year'    => post_str('end_year'),
        'grade'       => post_str('grade'),
        'description' => post_str('description'),
        'sort_order'  => post_int('sort_order', 0, 0, 9999),
    ];

    if ($item['degree'] === '') {
        $error = 'Degree is required.';
    } else {
        q(
            'UPDATE education SET degree = ?, institution = ?, field = ?, start_year = ?,
                    end_year = ?, grade = ?, description = ?, sort_order = ?
             WHERE id = ?',
            array_merge(array_values($item), [$editId])
        );

        set_flash('Education entry updated.');
        redirect('education_admin.php');
    }
}

$adminTitle  = 'Edit Education';
$activeAdmin = 'education_admin.php';
$formAction  = 'edit_education.php?id=' . $editId;
$submitLabel = 'Save changes';

require __DIR__ . '/admin_header.php';
require __DIR__ . '/education_form.php';
require __DIR__ . '/admin_footer.php';
