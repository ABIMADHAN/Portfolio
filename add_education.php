<?php
/** Create an education entry. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$error = '';
$item  = [
    'degree' => '', 'institution' => '', 'field' => '', 'start_year' => '',
    'end_year' => '', 'grade' => '', 'description' => '',
    'sort_order' => (int) fetch_value('SELECT COALESCE(MAX(sort_order) + 1, 0) FROM education'),
];

if (is_post()) {
    require_csrf('add_education.php');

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
            'INSERT INTO education (degree, institution, field, start_year, end_year, grade, description, sort_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            array_values($item)
        );

        set_flash('Education entry added.');
        redirect('education_admin.php');
    }
}

$adminTitle  = 'Add Education';
$activeAdmin = 'education_admin.php';
$formAction  = 'add_education.php';
$submitLabel = 'Add education';

require __DIR__ . '/admin_header.php';
require __DIR__ . '/education_form.php';
require __DIR__ . '/admin_footer.php';
