<?php
/** Update a certification. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$editId  = get_id();
$current = $editId > 0 ? fetch_one('SELECT * FROM certifications WHERE id = ?', [$editId]) : null;

if (!$current) {
    set_flash('That certification no longer exists.', 'error');
    redirect('certifications_admin.php');
}

$error = '';
$item  = $current;

if (is_post()) {
    require_csrf('edit_certification.php?id=' . $editId);

    $item = [
        'title'          => post_str('title'),
        'issuer'         => post_str('issuer'),
        'issue_date'     => post_str('issue_date'),
        'credential_url' => post_str('credential_url'),
        'image'          => (string) $current['image'],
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
                delete_upload($current['image']);
                $item['image'] = $uploaded;
            } elseif (post_bool('remove_image') === 1) {
                delete_upload($current['image']);
                $item['image'] = '';
            }
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }
    }

    if ($error === '') {
        q(
            'UPDATE certifications SET title = ?, issuer = ?, issue_date = ?, credential_url = ?,
                    image = ?, description = ?, sort_order = ?
             WHERE id = ?',
            array_merge(array_values($item), [$editId])
        );

        set_flash('Certification updated.');
        redirect('certifications_admin.php');
    }
}

$adminTitle  = 'Edit Certification';
$activeAdmin = 'certifications_admin.php';
$formAction  = 'edit_certification.php?id=' . $editId;
$submitLabel = 'Save changes';

require __DIR__ . '/admin_header.php';
require __DIR__ . '/certification_form.php';
require __DIR__ . '/admin_footer.php';
