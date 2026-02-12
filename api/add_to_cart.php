<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$action = isset($_POST['action']) ? $_POST['action'] : 'add';
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

// Validasi produk exists
$produk = getProduk($conn, $id);
if (!$produk) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
    exit;
}

if ($action === 'add') {
    // Check apakah produk sudah ada di cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id) {
            $item['qty'] += 1;
            $found = true;
            break;
        }
    }
    
    // Jika belum ada, tambah item baru
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $id,
            'qty' => 1
        ];
    }
} elseif ($action === 'update') {
    $index = isset($_POST['index']) ? (int)$_POST['index'] : -1;
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
    
    if ($index >= 0 && isset($_SESSION['cart'][$index])) {
        if ($qty > 0) {
            $_SESSION['cart'][$index]['qty'] = $qty;
        } else {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // re-index
        }
    }
}

echo json_encode(['success' => true]);
?>
