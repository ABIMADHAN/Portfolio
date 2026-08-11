<?php
/**
 * Global configuration.
 *
 * Every other file in the project starts by requiring this one. Values can be
 * overridden with environment variables so the same code runs unchanged on
 * XAMPP locally and on an EC2 / Elastic Beanstalk instance in AWS.
 */

declare(strict_types=1);

// ---------------------------------------------------------------------------
// Database
// ---------------------------------------------------------------------------
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'portfolio_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

// Create the database and tables automatically when they do not exist yet.
// Turn this off (env APP_AUTO_MIGRATE=0) once the schema is stable in prod.
define('AUTO_MIGRATE', getenv('APP_AUTO_MIGRATE') !== '0');

// ---------------------------------------------------------------------------
// Paths and uploads
// ---------------------------------------------------------------------------
define('APP_ROOT', __DIR__);
define('UPLOAD_ROOT', APP_ROOT . '/uploads');

// Sub-folders inside uploads/. Keys are the only values accepted by
// save_upload(), which keeps a bad "folder" parameter from escaping the tree.
const UPLOAD_FOLDERS = ['profile', 'projects', 'certificates'];

define('MAX_IMAGE_BYTES', 4 * 1024 * 1024);   // 4 MB
define('MAX_FILE_BYTES', 10 * 1024 * 1024);   // 10 MB

const ALLOWED_IMAGE_EXT = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
const ALLOWED_FILE_EXT  = ['pdf', 'doc', 'docx'];

// ---------------------------------------------------------------------------
// First-run admin account. Change the password from Dashboard > Account right
// after the first login; this constant is only used to seed the users table.
// ---------------------------------------------------------------------------
define('DEFAULT_ADMIN_USER', getenv('ADMIN_USER') ?: 'admin');
define('DEFAULT_ADMIN_PASS', getenv('ADMIN_PASS') ?: 'admin123');

// ---------------------------------------------------------------------------
// Session
// ---------------------------------------------------------------------------
define('SESSION_NAME', 'portfolio_admin');
define('SESSION_IDLE_TIMEOUT', 60 * 60 * 2); // 2 hours of inactivity

// ---------------------------------------------------------------------------
// Errors: log always, display only while debugging.
// ---------------------------------------------------------------------------
define('DEBUG_MODE', getenv('APP_DEBUG') === '1');

error_reporting(E_ALL);
ini_set('display_errors', DEBUG_MODE ? '1' : '0');
ini_set('log_errors', '1');

date_default_timezone_set(getenv('APP_TZ') ?: 'Asia/Kolkata');

// Behind an AWS load balancer the original scheme arrives in a header.
if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

require_once APP_ROOT . '/functions.php';
require_once APP_ROOT . '/database.php';
require_once APP_ROOT . '/auth.php';
