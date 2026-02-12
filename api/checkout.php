<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (empty($_SESSION['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Keranjang kosong']);
    exit;
}

$cart = $_SESSION['cart'];
$diskon_persen = isset($_POST['diskon_persen']) ? (float)$_POST['diskon_persen'] : 0;
$pajak_persen = isset($_POST['pajak_persen']) ? (float)$_POST['pajak_persen'] : 0;

// Hitung subtotal
$subtotal = 0;
foreach ($cart as $item) {
    $produk = getProduk($conn, $item['id']);
    if ($produk) {
        $subtotal += $produk['harga_jual'] * $item['qty'];
    }
}

// Hitung diskon & pajak
$diskon = ($subtotal * $diskon_persen) / 100;
$after_diskon = $subtotal - $diskon;
$pajak = ($after_diskon * $pajak_persen) / 100;
$total = $after_diskon + $pajak;

// Generate nomor transaksi
$no_transaksi = generateNoTransaksi();
$tanggal = date('Y-m-d H:i:s');
$kasir_nama = 'Admin'; // Bisa dari session login

// Insert Transaksi
$stmt = $conn->prepare("INSERT INTO transaksi (no_transaksi, tanggal, kasir_nama, subtotal, diskon, pajak, total, metode_bayar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$metode_bayar = 'Cash';
$stmt->bind_param('sssdddds', $no_transaksi, $tanggal, $kasir_nama, $subtotal, $diskon, $pajak, $total, $metode_bayar);
$stmt->execute();
$transaksi_id = $conn->insert_id;

// Insert Detail Transaksi & Update Stok
foreach ($cart as $item) {
    $produk = getProduk($conn, $item['id']);
    if ($produk) {
        $qty = $item['qty'];
        $harga_satuan = $produk['harga_jual'];
        $total_item = $harga_satuan * $qty;

        // Insert detail
        $stmt = $conn->prepare("INSERT INTO transaksi_detail (transaksi_id, produk_id, qty, harga_satuan, total) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('iiidd', $transaksi_id, $item['id'], $qty, $harga_satuan, $total_item);
        $stmt->execute();

        // Update stok
        $new_stok = $produk['stok'] - $qty;
        $stmt = $conn->prepare("UPDATE produk SET stok = ? WHERE id = ?");
        $stmt->bind_param('ii', $new_stok, $item['id']);
        $stmt->execute();
    }
}

// Clear keranjang
unset($_SESSION['cart']);
$_SESSION['cart'] = [];

// Return response
echo json_encode([
    'success' => true,
    'no_transaksi' => $no_transaksi,
    'tanggal' => date('d-m-Y H:i:s', strtotime($tanggal)),
    'subtotal' => $subtotal,
    'diskon' => $diskon,
    'pajak' => $pajak,
    'total' => $total
]);
?>
