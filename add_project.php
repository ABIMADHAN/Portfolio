<?php
/** Create a project. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$error   = '';
$project = [
    'title' => '', 'category' => 'cloud', 'summary' => '', 'tags' => '',
    'features' => '', 'challenge' => '', 'solution' => '', 'architecture' => '',
    'impact' => '', 'image' => '', 'github_url' => '', 'live_url' => '',
    'featured' => 0, 'sort_order' => (int) fetch_value('SELECT COALESCE(MAX(sort_order) + 1, 0) FROM projects'),
];

if (is_post()) {
    require_csrf('add_project.php');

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
        'image'        => '',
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
                $project['image'] = $uploaded;
            }
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }
    }

    if ($error === '') {
        q(
            'INSERT INTO projects
                (title, category, summary, tags, features, challenge, solution, architecture,
                 impact, image, github_url, live_url, featured, sort_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            array_values($project)
        );

        set_flash('Project added.');
        redirect('projects_admin.php');
    }
}

$adminTitle  = 'Add Project';
$activeAdmin = 'projects_admin.php';
$formAction  = 'add_project.php';
$submitLabel = 'Add project';

require __DIR__ . '/admin_header.php';
require __DIR__ . '/project_form.php';
require __DIR__ . '/admin_footer.php';
