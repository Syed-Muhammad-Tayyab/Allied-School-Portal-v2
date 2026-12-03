<?php
/**
 * Allied School Portal — Database & Core Helper Configuration
 * Path: config/db.php
 *
 * Developed by Syed Muhammad Tayyab
 *
 * Settings are read from environment variables first (Docker / hosting),
 * then from an optional config/config.local.php file, then fall back to
 * XAMPP defaults (root / no password).
 */

// ---------------------------------------------------------------
// 1. Connection settings
// ---------------------------------------------------------------
$__local = __DIR__ . '/config.local.php';
if (is_file($__local)) {
    require_once $__local; // may define DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_PORT
}

if (!defined('DB_HOST')) define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
if (!defined('DB_PORT')) define('DB_PORT', getenv('DB_PORT') ?: '3306');
if (!defined('DB_NAME')) define('DB_NAME', getenv('DB_NAME') ?: 'allied_portal');
if (!defined('DB_USER')) define('DB_USER', getenv('DB_USER') ?: 'root');
if (!defined('DB_PASS')) define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
if (!defined('APP_DEBUG')) define('APP_DEBUG', getenv('APP_DEBUG') === '1');

// Max sizes accepted for uploads (must match shared.js limits)
const MAX_IMAGE_BYTES = 2 * 1024 * 1024;
const MAX_FILE_BYTES  = 8 * 1024 * 1024;

// ---------------------------------------------------------------
// 2. Secure session bootstrap (call before reading $_SESSION)
// ---------------------------------------------------------------
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'secure'   => $https,
            'samesite' => 'Lax',
        ]);
        session_name('ALLIEDSESSID');
        session_start();
    }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
}

// ---------------------------------------------------------------
// 3. PDO connection (one per request) + automatic schema upgrade
// ---------------------------------------------------------------
function getDB() {
    static $db = null;
    if ($db === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $db = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            ensureSchema($db);
        } catch (PDOException $e) {
            if (!headers_sent()) {
                http_response_code(500);
                header('Content-Type: application/json');
            }
            echo json_encode([
                'success' => false,
                'error'   => 'Database connection failed. Check config/db.php and make sure MySQL is running.'
                             . (APP_DEBUG ? ' (' . $e->getMessage() . ')' : '')
            ]);
            exit;
        }
    }
    return $db;
}

/**
 * Brings an older allied_portal database (from the first PHP version)
 * up to the current schema without losing data. Runs once per schema
 * version — the version number is cached in the `settings` table.
 */
function ensureSchema(PDO $db) {
    $SCHEMA_VERSION = '2';

    $db->exec("CREATE TABLE IF NOT EXISTS `settings` (
        `skey` VARCHAR(60) PRIMARY KEY,
        `svalue` TEXT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $cur = $db->query("SELECT svalue FROM settings WHERE skey = 'schema_version'")->fetchColumn();
    if ($cur === $SCHEMA_VERSION) return;

    $hasColumn = function ($table, $col) use ($db) {
        $st = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
        $st->execute([$table, $col]);
        return (int)$st->fetchColumn() > 0;
    };

    // Students: section / roll / status / created_at
    if (!$hasColumn('students', 'section'))    $db->exec("ALTER TABLE students ADD COLUMN `section` VARCHAR(30) NOT NULL DEFAULT 'All'");
    if (!$hasColumn('students', 'roll_no'))    $db->exec("ALTER TABLE students ADD COLUMN `roll_no` VARCHAR(20) NULL");
    if (!$hasColumn('students', 'status'))     $db->exec("ALTER TABLE students ADD COLUMN `status` VARCHAR(10) NOT NULL DEFAULT 'active'");
    if (!$hasColumn('students', 'created_at')) $db->exec("ALTER TABLE students ADD COLUMN `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP");

    $db->exec("CREATE TABLE IF NOT EXISTS `applications` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `student_name` VARCHAR(100) NOT NULL,
        `father_name` VARCHAR(100) NULL,
        `dob` DATE NULL,
        `class_applied` VARCHAR(100) NOT NULL,
        `phone` VARCHAR(30) NOT NULL,
        `email` VARCHAR(120) NULL,
        `address` TEXT NULL,
        `previous_school` VARCHAR(150) NULL,
        `message` TEXT NULL,
        `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $db->exec("CREATE TABLE IF NOT EXISTS `messages` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(120) NULL,
        `phone` VARCHAR(30) NULL,
        `subject` VARCHAR(150) NULL,
        `body` TEXT NOT NULL,
        `is_read` TINYINT(1) NOT NULL DEFAULT 0,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $db->exec("CREATE TABLE IF NOT EXISTS `challans` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `challan_no` VARCHAR(40) NOT NULL UNIQUE,
        `student_id` VARCHAR(30) NOT NULL,
        `student_name` VARCHAR(100) NOT NULL,
        `class_name` VARCHAR(100) NULL,
        `section` VARCHAR(30) NULL,
        `fee_month` VARCHAR(40) NULL,
        `amount` INT NOT NULL DEFAULT 0,
        `fine` INT NOT NULL DEFAULT 0,
        `due_date` DATE NULL,
        `bank` VARCHAR(100) NULL,
        `account_no` VARCHAR(60) NULL,
        `account_title` VARCHAR(150) NULL,
        `status` VARCHAR(10) NOT NULL DEFAULT 'unpaid',
        `paid_at` DATETIME NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (`student_id`),
        INDEX (`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $st = $db->prepare("INSERT INTO settings (skey, svalue) VALUES ('schema_version', ?) ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)");
    $st->execute([$SCHEMA_VERSION]);
}

// ---------------------------------------------------------------
// 4. Request / response helpers used by every API endpoint
// ---------------------------------------------------------------
function jsonOut(array $payload, int $status = 200) {
    if (!headers_sent()) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');
    }
    echo json_encode($payload);
    exit;
}

function fail(string $msg, int $status = 400) {
    jsonOut(['success' => false, 'error' => $msg], $status);
}

function readJson(): array {
    static $cache = null;
    if ($cache === null) {
        $raw = file_get_contents('php://input');
        $cache = json_decode($raw ?: '[]', true);
        if (!is_array($cache)) $cache = [];
    }
    return $cache;
}

/** Rejects state-changing requests that do not carry the session CSRF token. */
function requireCsrf() {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        fail('POST required.', 405);
    }
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        fail('Your session expired. Please refresh the page and try again.', 419);
    }
}

function currentAdmin() {
    return (isset($_SESSION['user']) && is_array($_SESSION['user'])) ? $_SESSION['user'] : null;
}

function currentStudent() {
    return (isset($_SESSION['student']) && is_array($_SESSION['student'])) ? $_SESSION['student'] : null;
}

function adminHasPerm($perm) {
    $u = currentAdmin();
    if (!$u) return false;
    if ($u['role'] === 'head_admin') return true;
    $perms = $u['permissions'] ?? [];
    return in_array('all', $perms, true) || ($perm !== '' && in_array($perm, $perms, true));
}

function requireAdmin($perm = '') {
    if (!currentAdmin()) fail('Authentication required. Please log in as an admin.', 401);
    if ($perm !== '' && !adminHasPerm($perm)) fail('Access denied: you do not have the "' . $perm . '" permission.', 403);
    return currentAdmin();
}

function requireHeadAdmin() {
    $u = currentAdmin();
    if (!$u || $u['role'] !== 'head_admin') fail('Only the Head Admin can perform this action.', 403);
    return $u;
}

function str($v, $max = 255) {
    $v = trim((string)($v ?? ''));
    return function_exists('mb_substr') ? mb_substr($v, 0, $max) : substr($v, 0, $max);
}

// ---------------------------------------------------------------
// 5. Passwords — bcrypt hashes, with transparent upgrade of old
//    plain-text rows from the first version of the portal.
// ---------------------------------------------------------------
function hashPassword($plain) {
    return password_hash($plain, PASSWORD_DEFAULT);
}

/**
 * Returns true when $plain matches $stored. If $stored is a legacy
 * plain-text value and it matches, $rehash is set to a new hash so
 * the caller can upgrade the row.
 */
function checkPassword($plain, $stored, &$rehash = null) {
    $rehash = null;
    if ($stored === null || $stored === '') return false;
    $info = password_get_info($stored);
    if (!empty($info['algo'])) {
        if (!password_verify($plain, $stored)) return false;
        if (password_needs_rehash($stored, PASSWORD_DEFAULT)) $rehash = hashPassword($plain);
        return true;
    }
    if (hash_equals((string)$stored, (string)$plain)) {
        $rehash = hashPassword($plain);
        return true;
    }
    return false;
}

// ---------------------------------------------------------------
// 6. Uploads — decode a Base64 data URL to /uploads with a strict
//    extension allow-list (no executable files can ever be written).
// ---------------------------------------------------------------
function saveBase64File($base64String, $originalName = '') {
    if (empty($base64String)) return '';
    if (strpos($base64String, 'data:') !== 0) {
        // Not an upload: keep emojis, existing uploads/ paths and http(s) URLs only
        if (strpos($base64String, 'uploads/') === 0) {
            return preg_match('#^uploads/[A-Za-z0-9._-]+$#', $base64String) ? $base64String : '';
        }
        if (preg_match('#^https?://#i', $base64String)) return substr($base64String, 0, 500);
        return function_exists('mb_substr') ? mb_substr($base64String, 0, 16) : substr($base64String, 0, 16); // emoji / short icon
    }

    $parts = explode(',', $base64String, 2);
    if (count($parts) < 2) return '';
    preg_match('/^data:([^;]+);base64$/', $parts[0], $m);
    $mimeType = strtolower($m[1] ?? '');

    $allowed = [
        'image/jpeg' => 'jpg', 'image/jpg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif',
        'image/webp' => 'webp', 'application/pdf' => 'pdf', 'text/plain' => 'txt',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-powerpoint' => 'ppt',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'application/zip' => 'zip', 'application/x-zip-compressed' => 'zip',
    ];
    $safeExt = ['jpg','jpeg','png','gif','webp','pdf','txt','doc','docx','ppt','pptx','xls','xlsx','zip'];

    $ext = $allowed[$mimeType] ?? '';
    if ($ext === '' && $originalName !== '') {
        $guess = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (in_array($guess, $safeExt, true)) $ext = $guess;
    }
    if ($ext === '') fail('This file type is not allowed. Use images, PDF, Word, PowerPoint, Excel, TXT or ZIP.');

    $decoded = base64_decode($parts[1], true);
    if ($decoded === false) fail('The uploaded file could not be read.');

    $isImage = strpos($mimeType, 'image/') === 0;
    $limit = $isImage ? MAX_IMAGE_BYTES : MAX_FILE_BYTES;
    if (strlen($decoded) > $limit) fail('File is too large (max ' . ($limit / 1048576) . ' MB).');

    if ($isImage && @getimagesizefromstring($decoded) === false) fail('The uploaded image is not valid.');

    $uploadsDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
    if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);

    $filename = 'file_' . bin2hex(random_bytes(10)) . '.' . $ext;
    if (file_put_contents($uploadsDir . $filename, $decoded) === false) fail('Could not save the uploaded file on the server.', 500);
    return 'uploads/' . $filename;
}

/** Deletes a file that lives inside /uploads (ignores anything else). */
function deleteUpload($path) {
    if (!$path || !preg_match('#^uploads/[A-Za-z0-9._-]+$#', $path)) return;
    $full = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . basename($path);
    if (is_file($full)) @unlink($full);
}
