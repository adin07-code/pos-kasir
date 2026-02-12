<?php
session_start();

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pos_kasir');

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

// Base URL
define('BASE_URL', 'http://localhost/pos-kasir/');

// Role permissions
define('ROLE_ADMIN', 'admin');
define('ROLE_KASIR', 'kasir');
define('ROLE_MANAJER', 'manajer');
?>
