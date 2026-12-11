<?php
session_start();

// Load .env from project root if present (for Hostinger / production deployment)
$envFile = __DIR__ . '/../.env';
if (is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) {
            continue;
        }
        list($key, $val) = explode('=', $line, 2);
        $key = trim($key);
        $val = trim($val, " \t\n\r\0\x0B\"'");
        if (getenv($key) === false) {
            putenv("$key=$val");
            $_ENV[$key] = $val;
        }
    }
}

// Database Configuration (reads from .env / environment variables, falls back to local XAMPP defaults)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_NAME', getenv('DB_NAME') ?: 'pos_kasir');

// Create Connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Initialize session cart if not exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Dynamic Base URL (works on both Hostinger HTTPS and local XAMPP)
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$isLocal = (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false);
$defaultBaseUrl = $isLocal ? 'http://localhost/pos-kasir/' : ('https://' . $host . '/');
define('BASE_URL', getenv('BASE_URL') ?: $defaultBaseUrl);

// Role permissions
define('ROLE_ADMIN', 'admin');
define('ROLE_KASIR', 'kasir');
define('ROLE_MANAJER', 'manajer');
?>
