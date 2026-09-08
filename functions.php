<?php
/**
 * Shared helpers: output escaping, input reading, settings access, uploads.
 */

declare(strict_types=1);

// ---------------------------------------------------------------------------
// Output
// ---------------------------------------------------------------------------

/** Escape a value for safe HTML output. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Echo an escaped value. */
function eh($value): void
{
    echo e($value);
}

/** Escape a URL for an href/src attribute, blocking javascript: and data:. */
function e_url($value): string
{
    $url = trim((string) $value);
    if ($url === '') {
        return '';
    }
    if (preg_match('/^\s*(javascript|data|vbscript):/i', $url)) {
        return '#';
    }
    return e($url);
}

/** Truncate for table cells and previews. */
function excerpt(?string $text, int $limit = 90): string
{
    $text = trim(preg_replace('/\s+/', ' ', (string) $text));
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return mb_substr($text, 0, $limit - 1) . '…';
}

/** Format a stored DATETIME for display. */
function format_time(?string $value): string
{
    if (!$value) {
        return '-';
    }
    $ts = strtotime($value);
    return $ts ? date('d M Y, H:i', $ts) : '-';
}

// ---------------------------------------------------------------------------
// Input
// ---------------------------------------------------------------------------

/** Read a POST field as a trimmed string. */
function post_str(string $key, string $default = ''): string
{
    $value = $_POST[$key] ?? $default;
    return is_scalar($value) ? trim((string) $value) : $default;
}

/** Read a POST field as an int clamped to an optional range. */
function post_int(string $key, int $default = 0, ?int $min = null, ?int $max = null): int
{
    $raw   = $_POST[$key] ?? null;
    $value = is_numeric($raw) ? (int) $raw : $default;

    if ($min !== null && $value < $min) {
        $value = $min;
    }
    if ($max !== null && $value > $max) {
        $value = $max;
    }
    return $value;
}

/** Read a POST checkbox as 0/1 for a TINYINT column. */
function post_bool(string $key): int
{
    return (isset($_POST[$key]) && $_POST[$key] !== '' && $_POST[$key] !== '0') ? 1 : 0;
}

/** Read a GET id, or 0 when it is missing or not a positive integer. */
function get_id(string $key = 'id'): int
{
    $raw = $_GET[$key] ?? 0;
    return (is_numeric($raw) && (int) $raw > 0) ? (int) $raw : 0;
}

/** Split a textarea into a list of non-empty trimmed lines. */
function lines_to_list(?string $text): array
{
    $out = [];
    foreach (preg_split('/\r\n|\r|\n/', (string) $text) ?: [] as $line) {
        $line = trim($line);
        if ($line !== '') {
            $out[] = $line;
        }
    }
    return $out;
}

/** Split a comma separated string into a clean list. */
function csv_to_list(?string $text): array
{
    $out = [];
    foreach (explode(',', (string) $text) as $item) {
        $item = trim($item);
        if ($item !== '') {
            $out[] = $item;
        }
    }
    return $out;
}

// ---------------------------------------------------------------------------
// Settings
// ---------------------------------------------------------------------------

/** All settings as a key => value map, loaded once per request. */
function settings(): array
{
    static $cache = null;

    if ($cache === null) {
        $cache = default_settings();
        foreach (fetch_all('SELECT setting_key, setting_value FROM settings') as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }

    return $cache;
}

/** One setting value, falling back to the shipped default. */
function setting(string $key, string $default = ''): string
{
    $all = settings();
    $value = $all[$key] ?? $default;
    return $value === null ? $default : (string) $value;
}

/** A multi-line setting as a list. */
function setting_list(string $key): array
{
    return lines_to_list(setting($key));
}

/** Insert or update one setting. */
function save_setting(string $key, string $value): void
{
    q(
        'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
        [$key, $value]
    );
}

/** Insert or update a batch of settings. */
function save_settings(array $pairs): void
{
    foreach ($pairs as $key => $value) {
        save_setting((string) $key, (string) $value);
    }
}

// ---------------------------------------------------------------------------
// Navigation / flash
// ---------------------------------------------------------------------------

/** Redirect and stop. */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/** Store a one-shot message shown on the next page render. */
function set_flash(string $message, string $kind = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'kind' => $kind];
}

/** Pull and clear the pending flash message. */
function take_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

/** Render the pending flash message, if any. */
function render_flash(): void
{
    $flash = take_flash();
    if (!$flash) {
        return;
    }
    $kind = ($flash['kind'] ?? 'success') === 'error' ? 'error' : 'success';
    echo '<div class="alert ' . $kind . '">' . e($flash['message']) . '</div>';
}

// ---------------------------------------------------------------------------
// Uploads
// ---------------------------------------------------------------------------

/**
 * Move an uploaded file into uploads/<folder>/.
 *
 * Returns the site-relative path (e.g. "uploads/projects/project_ab12.jpg"),
 * or null when no file was submitted. Throws RuntimeException on a bad upload
 * so the calling page can show the reason.
 */
function save_upload(string $field, string $folder, string $kind = 'image', string $namePrefix = 'file'): ?string
{
    if (!in_array($folder, UPLOAD_FOLDERS, true)) {
        throw new RuntimeException('Invalid upload folder.');
    }

    $file = $_FILES[$field] ?? null;
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed (error code ' . (int) $file['error'] . ').');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Invalid upload.');
    }

    $isCert  = $kind === 'cert' || $kind === 'certificate';
    $isImage = $kind === 'image';
    
    if ($isCert) {
        $allowed  = array_merge(ALLOWED_IMAGE_EXT, ['pdf']);
        $maxBytes = MAX_FILE_BYTES;
    } else {
        $allowed  = $isImage ? ALLOWED_IMAGE_EXT : ALLOWED_FILE_EXT;
        $maxBytes = $isImage ? MAX_IMAGE_BYTES : MAX_FILE_BYTES;
    }

    if ((int) $file['size'] > $maxBytes) {
        throw new RuntimeException('File is too large. Limit is ' . round($maxBytes / 1048576, 1) . ' MB.');
    }

    $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        throw new RuntimeException('Unsupported file type. Allowed: ' . implode(', ', $allowed) . '.');
    }

    // Confirm images really are images rather than trusting the extension.
    if (in_array($ext, ALLOWED_IMAGE_EXT, true) && @getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('That file is not a readable image.');
    }

    $dir = UPLOAD_ROOT . '/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException('Upload folder could not be created.');
    }

    $safePrefix = preg_replace('/[^a-z0-9_-]+/i', '', $namePrefix) ?: 'file';
    $filename   = $safePrefix . '_' . bin2hex(random_bytes(5)) . '.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) {
        throw new RuntimeException('Could not save the uploaded file.');
    }

    @chmod($dir . '/' . $filename, 0644);

    return 'uploads/' . $folder . '/' . $filename;
}

/**
 * Delete a previously uploaded file. Only paths inside uploads/ are touched,
 * and only plain filenames, so a crafted value cannot walk out of the tree.
 */
function delete_upload(?string $relativePath): void
{
    $path = trim((string) $relativePath);
    if ($path === '' || strpos($path, 'uploads/') !== 0) {
        return;
    }

    $parts = explode('/', $path);
    if (count($parts) !== 3 || !in_array($parts[1], UPLOAD_FOLDERS, true)) {
        return;
    }

    $name = basename($parts[2]);
    // Never remove the seeded profile assets shipped with the project.
    if (in_array($name, ['profile.jpg', 'Madhan_G_Resume.pdf'], true)) {
        return;
    }

    $full = UPLOAD_ROOT . '/' . $parts[1] . '/' . $name;
    if (is_file($full)) {
        @unlink($full);
    }
}

// ---------------------------------------------------------------------------
// Content readers used by the public pages
// ---------------------------------------------------------------------------

function get_skills(): array
{
    return fetch_all('SELECT * FROM skills ORDER BY sort_order, id');
}

function get_projects(bool $featuredOnly = false): array
{
    $sql = 'SELECT * FROM projects';
    if ($featuredOnly) {
        $sql .= ' WHERE featured = 1';
    }
    return fetch_all($sql . ' ORDER BY sort_order, id');
}

function get_project(int $id): ?array
{
    return fetch_one('SELECT * FROM projects WHERE id = ?', [$id]);
}

function get_experience(): array
{
    return fetch_all('SELECT * FROM experience ORDER BY sort_order, id');
}

function get_education(): array
{
    return fetch_all('SELECT * FROM education ORDER BY sort_order, id');
}

function get_certifications(): array
{
    return fetch_all('SELECT * FROM certifications ORDER BY sort_order, id');
}

function get_messages(): array
{
    return fetch_all('SELECT * FROM messages ORDER BY created_at DESC, id DESC');
}

function count_unread_messages(): int
{
    return (int) fetch_value('SELECT COUNT(*) FROM messages WHERE is_read = 0');
}

/** Distinct project categories, used to build the filter row. */
function project_categories(): array
{
    $rows = fetch_all("SELECT DISTINCT category FROM projects WHERE category <> '' ORDER BY category");
    return array_column($rows, 'category');
}

/** Render a "2023 - Present" style period from a row. */
function period_label(array $row): string
{
    $start = trim((string) ($row['start_date'] ?? ''));
    $end   = !empty($row['is_current']) ? 'Present' : trim((string) ($row['end_date'] ?? ''));

    if ($start === '' && $end === '') {
        return '';
    }
    if ($start === '' || $end === '' || $start === $end) {
        return $start !== '' ? $start : $end;
    }
    return $start . ' - ' . $end;
}
