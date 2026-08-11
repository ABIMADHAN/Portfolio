<?php
/** Admin account: display name, username and password. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

require_login();

$user    = current_user();
$account = fetch_one('SELECT * FROM users WHERE id = ?', [$user['id']]);

if (!$account) {
    // The row was removed while the session was still open.
    logout_admin();
    set_flash('Your account no longer exists.', 'error');
    redirect('login.php');
}

$error = '';

if (is_post()) {
    require_csrf('profile.php');

    $action = post_str('action');

    if ($action === 'details') {
        $name     = post_str('name');
        $username = post_str('username');

        if ($name === '' || $username === '') {
            $error = 'Name and username are both required.';
        } elseif (!preg_match('/^[A-Za-z0-9._-]{3,60}$/', $username)) {
            $error = 'Username must be 3-60 characters: letters, digits, dot, dash or underscore.';
        } else {
            $taken = fetch_value('SELECT COUNT(*) FROM users WHERE username = ? AND id <> ?', [$username, $user['id']]);
            if ((int) $taken > 0) {
                $error = 'That username is already taken.';
            } else {
                q('UPDATE users SET name = ?, username = ? WHERE id = ?', [$name, $username, $user['id']]);
                $_SESSION['admin_name'] = $name;
                $_SESSION['admin_user'] = $username;

                set_flash('Account details updated.');
                redirect('profile.php');
            }
        }
    } elseif ($action === 'password') {
        $currentPass = (string) ($_POST['current_password'] ?? '');
        $newPass     = (string) ($_POST['new_password'] ?? '');
        $confirmPass = (string) ($_POST['confirm_password'] ?? '');

        if (!password_verify($currentPass, (string) $account['password'])) {
            $error = 'Your current password is not correct.';
        } elseif (strlen($newPass) < 8) {
            $error = 'The new password must be at least 8 characters.';
        } elseif ($newPass !== $confirmPass) {
            $error = 'The new passwords do not match.';
        } else {
            q(
                'UPDATE users SET password = ? WHERE id = ?',
                [password_hash($newPass, PASSWORD_DEFAULT), $user['id']]
            );

            set_flash('Password changed.');
            redirect('profile.php');
        }
    }
}

$usingDefaultPassword = password_verify(DEFAULT_ADMIN_PASS, (string) $account['password']);

$adminTitle  = 'Account';
$activeAdmin = 'profile.php';

require __DIR__ . '/admin_header.php';
?>

<?php if ($error !== ''): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($usingDefaultPassword): ?>
  <div class="alert error">
    You are still using the default password. Change it below before putting this site online.
  </div>
<?php endif; ?>

<div class="panel form-panel">
  <div class="panel-head"><h2>Account details</h2></div>

  <form method="post" action="profile.php">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="details">

    <div class="form-grid">
      <div class="field">
        <label for="name">Display name</label>
        <input class="input" id="name" name="name" type="text"
               value="<?= e($account['name']) ?>" required maxlength="120">
      </div>

      <div class="field">
        <label for="username">Username</label>
        <input class="input" id="username" name="username" type="text"
               value="<?= e($account['username']) ?>" required maxlength="60">
      </div>

      <div class="field span-2">
        <p class="hint">Last sign-in: <?= e(format_time($account['last_login'])) ?></p>
      </div>
    </div>

    <div class="form-actions">
      <button class="btn primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save details</button>
    </div>
  </form>
</div>

<div class="panel form-panel">
  <div class="panel-head"><h2>Change password</h2></div>

  <form method="post" action="profile.php">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="password">

    <div class="form-grid">
      <div class="field span-2">
        <label for="current_password">Current password</label>
        <input class="input" id="current_password" name="current_password" type="password"
               autocomplete="current-password" required>
      </div>

      <div class="field">
        <label for="new_password">New password</label>
        <input class="input" id="new_password" name="new_password" type="password"
               autocomplete="new-password" required minlength="8">
        <p class="hint">At least 8 characters.</p>
      </div>

      <div class="field">
        <label for="confirm_password">Confirm new password</label>
        <input class="input" id="confirm_password" name="confirm_password" type="password"
               autocomplete="new-password" required minlength="8">
      </div>
    </div>

    <div class="form-actions">
      <button class="btn primary" type="submit"><i class="fa-solid fa-key"></i> Change password</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/admin_footer.php'; ?>
