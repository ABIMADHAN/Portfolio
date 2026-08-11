<?php
/** Create a skill. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$error = '';
$skill = [
    'name'        => '',
    'percent'     => 80,
    'description' => '',
    'category'    => 'Core',
    'sort_order'  => (int) fetch_value('SELECT COALESCE(MAX(sort_order) + 1, 0) FROM skills'),
];

if (is_post()) {
    require_csrf('add_skill.php');

    $skill = [
        'name'        => post_str('name'),
        'percent'     => post_int('percent', 80, 0, 100),
        'description' => post_str('description'),
        'category'    => post_str('category', 'General') ?: 'General',
        'sort_order'  => post_int('sort_order', 0, 0, 9999),
    ];

    if ($skill['name'] === '') {
        $error = 'Skill name is required.';
    } else {
        q(
            'INSERT INTO skills (name, percent, description, category, sort_order) VALUES (?, ?, ?, ?, ?)',
            array_values($skill)
        );

        set_flash('Skill added.');
        redirect('skills_admin.php');
    }
}

$adminTitle  = 'Add Skill';
$activeAdmin = 'skills_admin.php';
$formAction  = 'add_skill.php';
$submitLabel = 'Add skill';

require __DIR__ . '/admin_header.php';
require __DIR__ . '/skill_form.php';
require __DIR__ . '/admin_footer.php';
