<?php
/** Update an existing skill. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$editId  = get_id();
$current = $editId > 0 ? fetch_one('SELECT * FROM skills WHERE id = ?', [$editId]) : null;

if (!$current) {
    set_flash('That skill no longer exists.', 'error');
    redirect('skills_admin.php');
}

$error = '';
$skill = $current;

if (is_post()) {
    require_csrf('edit_skill.php?id=' . $editId);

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
            'UPDATE skills SET name = ?, percent = ?, description = ?, category = ?, sort_order = ? WHERE id = ?',
            array_merge(array_values($skill), [$editId])
        );

        set_flash('Skill updated.');
        redirect('skills_admin.php');
    }
}

$adminTitle  = 'Edit Skill';
$activeAdmin = 'skills_admin.php';
$formAction  = 'edit_skill.php?id=' . $editId;
$submitLabel = 'Save changes';

require __DIR__ . '/admin_header.php';
require __DIR__ . '/skill_form.php';
require __DIR__ . '/admin_footer.php';
