<?php
/** Admin home: counts, recent messages, quick links. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$stats = [
    ['Projects',       (int) fetch_value('SELECT COUNT(*) FROM projects'),       'fa-diagram-project', 'projects_admin.php'],
    ['Skills',         (int) fetch_value('SELECT COUNT(*) FROM skills'),         'fa-layer-group',     'skills_admin.php'],
    ['Experience',     (int) fetch_value('SELECT COUNT(*) FROM experience'),     'fa-briefcase',       'experience_admin.php'],
    ['Education',      (int) fetch_value('SELECT COUNT(*) FROM education'),      'fa-graduation-cap',  'education_admin.php'],
    ['Certifications', (int) fetch_value('SELECT COUNT(*) FROM certifications'), 'fa-award',           'certifications_admin.php'],
    ['Messages',       (int) fetch_value('SELECT COUNT(*) FROM messages'),       'fa-envelope',        'messages.php'],
];

$unread   = count_unread_messages();
$recent   = fetch_all('SELECT * FROM messages ORDER BY created_at DESC, id DESC LIMIT 5');
$adminTitle  = 'Dashboard';
$activeAdmin = 'dashboard.php';

require __DIR__ . '/admin_header.php';
?>

<?php if ($unread > 0): ?>
  <div class="alert info">
    You have <strong><?= $unread ?></strong> unread message<?= $unread === 1 ? '' : 's' ?>.
    <a href="messages.php">Read them</a>.
  </div>
<?php endif; ?>

<div class="stat-grid">
  <?php foreach ($stats as [$label, $count, $icon, $href]): ?>
    <a class="stat-card" href="<?= e($href) ?>">
      <i class="fa-solid <?= e($icon) ?>"></i>
      <strong><?= $count ?></strong>
      <span><?= e($label) ?></span>
    </a>
  <?php endforeach; ?>
</div>

<div class="panel">
  <div class="panel-head">
    <h2>Quick actions</h2>
  </div>
  <div class="quick-row">
    <a class="btn primary" href="add_project.php"><i class="fa-solid fa-plus"></i> Add project</a>
    <a class="btn ghost" href="add_skill.php"><i class="fa-solid fa-plus"></i> Add skill</a>
    <a class="btn ghost" href="add_experience.php"><i class="fa-solid fa-plus"></i> Add experience</a>
    <a class="btn ghost" href="add_education.php"><i class="fa-solid fa-plus"></i> Add education</a>
    <a class="btn ghost" href="add_certification.php"><i class="fa-solid fa-plus"></i> Add certification</a>
    <a class="btn ghost" href="settings.php"><i class="fa-solid fa-sliders"></i> Edit site content</a>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <h2>Recent messages</h2>
    <a class="btn ghost small" href="messages.php">View all</a>
  </div>

  <?php if (!$recent): ?>
    <p class="empty-note">No messages yet.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr><th>From</th><th>Subject</th><th>Received</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recent as $message): ?>
            <tr>
              <td>
                <strong><?= e($message['name']) ?></strong><br>
                <span class="muted-line"><?= e($message['email']) ?></span>
              </td>
              <td><?= e(excerpt($message['subject'], 60)) ?></td>
              <td><?= e(format_time($message['created_at'])) ?></td>
              <td>
                <?php if ((int) $message['is_read'] === 1): ?>
                  <span class="tag">Read</span>
                <?php else: ?>
                  <span class="tag warn">Unread</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/admin_footer.php'; ?>
