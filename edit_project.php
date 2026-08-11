<?php
/** Update an existing project. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$editId  = get_id();
$current = $editId > 0 ? get_project($editId) : null;

if (!$current) {
    set_flash('That project no longer exists.', 'error');
    redirect('projects_admin.php');
}

$error   = '';
$project = $current;

if (is_post()) {
    require_csrf('edit_project.php?id=' . $editId);

    $project = [
        'title'        => post_str('title'),
        'category'     => strtolower(post_str('category', 'other')) ?: 'other',
        'summary'      => post_str('summary'),
        'tags'         => implode(', ', csv_to_list(post_str('tags'))),
        'features'     => post_str('features'),
        'challenge'    => post_str('challenge'),
        'solution'     => post_str('solution'),
        'architecture' => post_str('architecture'),
        'impact'       => post_str('impact'),
        'image'        => (string) $current['image'],
        'github_url'   => post_str('github_url'),
        'live_url'     => post_str('live_url'),
        'featured'     => post_bool('featured'),
        'sort_order'   => post_int('sort_order', 0, 0, 9999),
    ];

    if ($project['title'] === '') {
        $error = 'Project title is required.';
    }

    if ($error === '') {
        try {
            $uploaded = save_upload('image', 'projects', 'image', 'project');

            if ($uploaded !== null) {
                delete_upload($current['image']);
                $project['image'] = $uploaded;
            } elseif (post_bool('remove_image') === 1) {
                delete_upload($current['image']);
                $project['image'] = '';
            }
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }
    }

    if ($error === '') {
        q(
            'UPDATE projects SET
                title = ?, category = ?, summary = ?, tags = ?, features = ?, challenge = ?,
                solution = ?, architecture = ?, impact = ?, image = ?, github_url = ?,
                live_url = ?, featured = ?, sort_order = ?
             WHERE id = ?',
            array_merge(array_values($project), [$editId])
        );

        set_flash('Project updated.');
        redirect('projects_admin.php');
    }
}

$adminTitle  = 'Edit Project';
$activeAdmin = 'projects_admin.php';
$formAction  = 'edit_project.php?id=' . $editId;
$submitLabel = 'Save changes';

require __DIR__ . '/admin_header.php';
require __DIR__ . '/project_form.php';
require __DIR__ . '/admin_footer.php';
