<?php
/**
 * MediMind - Configuration File
 */

$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    $env = parse_ini_file($envPath, false, INI_SCANNER_RAW);
    if (is_array($env)) {
        foreach ($env as $key => $value) {
            $_ENV[$key] = $value;
            putenv($key . '=' . $value);
        }
    }
}

$appEnv = $_ENV['APP_ENV'] ?? 'production';
if ($appEnv === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) ? '1' : '0');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'UTC');

// Database configuration
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'medimind');
define('DB_CHARSET', 'utf8mb4');

// Application paths
define('BASE_URL', $_ENV['BASE_URL'] ?? 'http://localhost/medimind');
define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOAD_DIR', __DIR__ . '/../uploads');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);

// Security settings
define('PASSWORD_HASH_COST', 12);
define('CSRF_TOKEN_EXPIRE', 3600);
define('AUTH_TOKEN_EXPIRE', 86400 * 30);

// SMTP configuration
define('SMTP_HOST', $_ENV['SMTP_HOST'] ?? 'smtp.example.com');
define('SMTP_PORT', (int)($_ENV['SMTP_PORT'] ?? 587));
define('SMTP_USER', $_ENV['SMTP_USER'] ?? 'noreply@example.com');
define('SMTP_PASS', $_ENV['SMTP_PASS'] ?? '');
define('SMTP_FROM', $_ENV['SMTP_FROM'] ?? 'noreply@example.com');
define('SMTP_FROM_NAME', $_ENV['SMTP_FROM_NAME'] ?? 'MediMind System');

// WebRTC configuration
define('WEBRTC_STUN_SERVER', $_ENV['WEBRTC_STUN_SERVER'] ?? 'stun:stun.l.google.com:19302');
define('WEBRTC_TURN_SERVER', $_ENV['WEBRTC_TURN_SERVER'] ?? '');
define('WEBRTC_TURN_USERNAME', $_ENV['WEBRTC_TURN_USERNAME'] ?? '');
define('WEBRTC_TURN_CREDENTIAL', $_ENV['WEBRTC_TURN_CREDENTIAL'] ?? '');

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    die('We are experiencing technical difficulties. Please try again later.');
}

$systemSettings = [];
try {
    $stmt = $pdo->query('SELECT setting_key, setting_value FROM system_settings');
    while ($row = $stmt->fetch()) {
        $systemSettings[$row['setting_key']] = $row['setting_value'];
    }
} catch (PDOException $e) {
    error_log('Failed to load system settings: ' . $e->getMessage());
}

if (isset($systemSettings['system_timezone'])) {
    date_default_timezone_set($systemSettings['system_timezone']);
}

if (isset($systemSettings['maintenance_mode']) && $systemSettings['maintenance_mode'] == '1') {
    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
        die('The system is currently undergoing maintenance. Please check back later.');
    }
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['csrf_token_time'] = time();
}

require_once __DIR__ . '/functions.php';
?>
