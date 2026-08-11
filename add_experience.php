<?php
/** Create an experience entry. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$error = '';
$item  = [
    'role' => '', 'company' => '', 'location' => '', 'start_date' => '',
    'end_date' => '', 'is_current' => 0, 'description' => '',
    'sort_order' => (int) fetch_value('SELECT COALESCE(MAX(sort_order) + 1, 0) FROM experience'),
];

if (is_post()) {
    require_csrf('add_experience.php');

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
            'INSERT INTO experience (role, company, location, start_date, end_date, is_current, description, sort_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            array_values($item)
        );

        set_flash('Experience added.');
        redirect('experience_admin.php');
    }
}

$adminTitle  = 'Add Experience';
$activeAdmin = 'experience_admin.php';
$formAction  = 'add_experience.php';
$submitLabel = 'Add experience';

require __DIR__ . '/admin_header.php';
require __DIR__ . '/experience_form.php';
require __DIR__ . '/admin_footer.php';
