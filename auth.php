<?php
/**
 * Sessions, login checks and CSRF protection for the admin pages.
 */

declare(strict_types=1);

/** Start the session with hardened cookie flags. Safe to call repeatedly. */
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    // The app lives at the document root or in a sub-folder; scope the cookie
    // to whichever directory these scripts are served from.
    $path = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/'))), '/') . '/';

    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => $path,
        'httponly' => true,
        'secure'   => $https,
        'samesite' => 'Lax',
    ]);
    session_start();

    // Drop sessions that have been idle too long.
    $last = $_SESSION['last_activity'] ?? null;
    if ($last !== null && (time() - (int) $last) > SESSION_IDLE_TIMEOUT) {
        logout_admin();
        set_flash('Session expired. Please sign in again.', 'error');
    }
    $_SESSION['last_activity'] = time();
}

// ---------------------------------------------------------------------------
// Accounts
// ---------------------------------------------------------------------------

function find_user(string $username): ?array
{
    return fetch_one('SELECT * FROM users WHERE username = ?', [$username]);
}

/** Verify credentials and open an admin session. */
function login_admin(string $username, string $password): bool
{
    $user = find_user($username);

    // Always run a hash check so a missing user and a wrong password take a
    // comparable amount of time.
    $hash = $user['password'] ?? '$2y$10$invalidinvalidinvalidinvalidinvalidinvalidinvalidinvalidin';
    if (!password_verify($password, $hash) || $user === null) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_id']      = (int) $user['id'];
    $_SESSION['admin_user']    = $user['username'];
    $_SESSION['admin_name']    = $user['name'] ?: $user['username'];
    $_SESSION['last_activity'] = time();

    q('UPDATE users SET last_login = NOW() WHERE id = ?', [(int) $user['id']]);
    return true;
}

function logout_admin(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }

    session_destroy();
    session_start();
}

function is_logged_in(): bool
{
    return !empty($_SESSION['admin_user']);
}

function current_user(): array
{
    return [
        'id'       => (int) ($_SESSION['admin_id'] ?? 0),
        'username' => (string) ($_SESSION['admin_user'] ?? ''),
        'name'     => (string) ($_SESSION['admin_name'] ?? ''),
    ];
}

/** Guard placed at the top of every admin page. */
function require_login(): void
{
    start_session();

    if (!is_logged_in()) {
        set_flash('Please sign in to continue.', 'error');
        redirect('login.php');
    }
}

// ---------------------------------------------------------------------------
// CSRF
// ---------------------------------------------------------------------------

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

/** Hidden input to drop inside every state-changing form. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent)
        && !empty($_SESSION['csrf_token'])
        && hash_equals((string) $_SESSION['csrf_token'], $sent);
}

/** Guard for every admin POST handler. */
function require_csrf(string $redirectTo): void
{
    if (!csrf_valid()) {
        set_flash('Security check failed. Please try again.', 'error');
        redirect($redirectTo);
    }
}

/** True when the current request is a form submission. */
function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}
