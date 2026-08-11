<?php
/**
 * Admin entry point.
 *
 * Visit /admin.php - signed-in users land on the dashboard, everyone else
 * gets the login form.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

start_session();

redirect(is_logged_in() ? 'dashboard.php' : 'login.php');
