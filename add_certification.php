<?php
/** Create a certification. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$error = '';
$item  = [
    'title' => '', 'issuer' => '', 'issue_date' => '', 'credential_url' => '',
    'image' => '', 'description' => '',
    'sort_order' => (int) fetch_value('SELECT COALESCE(MAX(sort_order) + 1, 0) FROM certifications'),
];

if (is_post()) {
    require_csrf('add_certification.php');

    $item = [
        'title'          => post_str('title'),
        'issuer'         => post_str('issuer'),
        'issue_date'     => post_str('issue_date'),
        'credential_url' => post_str('credential_url'),
        'image'          => '',
        'description'    => post_str('description'),
        'sort_order'     => post_int('sort_order', 0, 0, 9999),
    ];

    if ($item['title'] === '') {
        $error = 'Certificate title is required.';
    }

    if ($error === '') {
        try {
            $uploaded = save_upload('image', 'certificates', 'image', 'cert');
            if ($uploaded !== null) {
                $item['image'] = $uploaded;
            }
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }
    }

    if ($error === '') {
        q(
            'INSERT INTO certifications (title, issuer, issue_date, credential_url, image, description, sort_order)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            array_values($item)
        );

        set_flash('Certification added.');
        redirect('certifications_admin.php');
    }
}

$adminTitle  = 'Add Certification';
$activeAdmin = 'certifications_admin.php';
$formAction  = 'add_certification.php';
$submitLabel = 'Add certification';

require __DIR__ . '/admin_header.php';
require __DIR__ . '/certification_form.php';
require __DIR__ . '/admin_footer.php';
