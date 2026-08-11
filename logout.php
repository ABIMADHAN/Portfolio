<?php
/** End the admin session and return to the login form. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

start_session();
logout_admin();

set_flash('You have been signed out.');
redirect('login.php');
