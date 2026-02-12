<?php
require_once '../includes/config.php';

$index = isset($_POST['index']) ? (int)$_POST['index'] : -1;

if ($index >= 0 && isset($_SESSION['cart'][$index])) {
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // re-index
}

echo json_encode(['success' => true]);
?>
