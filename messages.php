<?php
/** Contact form inbox: read, mark, delete. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

if (is_post()) {
    require_csrf('messages.php');

    $id     = post_int('id');
    $action = post_str('action');

    if ($id > 0) {
        switch ($action) {
            case 'read':
                q('UPDATE messages SET is_read = 1 WHERE id = ?', [$id]);
                set_flash('Marked as read.');
                break;

            case 'unread':
                q('UPDATE messages SET is_read = 0 WHERE id = ?', [$id]);
                set_flash('Marked as unread.');
                break;

            case 'delete':
                q('DELETE FROM messages WHERE id = ?', [$id]);
                set_flash('Message deleted.');
                break;

            default:
                set_flash('Unknown action.', 'error');
        }
    } elseif ($action === 'read_all') {
        q('UPDATE messages SET is_read = 1 WHERE is_read = 0');
        set_flash('All messages marked as read.');
    }

    redirect('messages.php');
}

$messages    = get_messages();
$unread      = count_unread_messages();
$adminTitle  = 'Messages';
$activeAdmin = 'messages.php';

require __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= count($messages) ?> message<?= count($messages) === 1 ? '' : 's' ?>
      <?php if ($unread > 0): ?><span class="pill"><?= $unread ?> unread</span><?php endif; ?>
    </h2>
    <?php if ($unread > 0): ?>
      <form class="inline-form" method="post" action="messages.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="read_all">
        <button class="btn ghost small" type="submit"><i class="fa-solid fa-check-double"></i> Mark all read</button>
      </form>
    <?php endif; ?>
  </div>

  <?php if (!$messages): ?>
    <p class="empty-note">No messages yet. Submissions from the contact page land here.</p>
  <?php endif; ?>

  <?php foreach ($messages as $message): ?>
    <article class="message-card<?= (int) $message['is_read'] === 0 ? ' unread' : '' ?>">
      <div class="message-head">
        <div>
          <strong><?= e($message['subject']) ?></strong>
          <?php if ((int) $message['is_read'] === 0): ?>
            <span class="tag warn">New</span>
          <?php endif; ?>
          <p class="muted-line">
            <?= e($message['name']) ?> &lt;<a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a>&gt;
            &middot; <?= e(format_time($message['created_at'])) ?>
            <?php if ($message['ip'] !== ''): ?>&middot; <?= e($message['ip']) ?><?php endif; ?>
          </p>
        </div>

        <div class="message-actions nowrap">
          <form class="inline-form" method="post" action="messages.php">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $message['id'] ?>">
            <input type="hidden" name="action" value="<?= (int) $message['is_read'] === 1 ? 'unread' : 'read' ?>">
            <button class="btn ghost small" type="submit">
              <?= (int) $message['is_read'] === 1 ? 'Mark unread' : 'Mark read' ?>
            </button>
          </form>

          <a class="btn ghost small" href="mailto:<?= e($message['email']) ?>?subject=<?= rawurlencode('Re: ' . $message['subject']) ?>">
            <i class="fa-solid fa-reply"></i> Reply
          </a>

          <form class="inline-form" method="post" action="messages.php" data-confirm="Delete this message?">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $message['id'] ?>">
            <input type="hidden" name="action" value="delete">
            <button class="btn danger small" type="submit"><i class="fa-solid fa-trash"></i></button>
          </form>
        </div>
      </div>

      <p class="message-body"><?= nl2br(e($message['message'])) ?></p>
    </article>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/admin_footer.php'; ?>
