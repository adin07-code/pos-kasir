<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$kode = trim($_POST['kode'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$kategori_id = isset($_POST['kategori_id']) ? (int)$_POST['kategori_id'] : NULL;
$harga_jual = (float)($_POST['harga_jual'] ?? 0);
$harga_beli = (float)($_POST['harga_beli'] ?? 0);
$stok = (int)($_POST['stok'] ?? 0);
$deskripsi = trim($_POST['deskripsi'] ?? '');
$gambar = $_FILES['gambar']['name'] ?? '';

if (empty($kode) || empty($nama) || $harga_jual <= 0) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

// Handle gambar upload
$gambar_name = '';
if (!empty($gambar)) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Format gambar tidak diizinkan']);
        exit;
    }
    
    if ($_FILES['gambar']['size'] > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'Ukuran gambar terlalu besar (max 5MB)']);
        exit;
    }
    
    $gambar_name = time() . '_' . $gambar;
    move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/uploads/' . $gambar_name);
}

if ($id > 0) {
    // Update produk
    if (!empty($gambar_name)) {
        $stmt = $conn->prepare("UPDATE produk SET kode=?, nama=?, kategori_id=?, harga_jual=?, harga_beli=?, stok=?, deskripsi=?, gambar=? WHERE id=?");
        $stmt->bind_param('ssidddiss', $kode, $nama, $kategori_id, $harga_jual, $harga_beli, $stok, $deskripsi, $gambar_name, $id);
    } else {
        $stmt = $conn->prepare("UPDATE produk SET kode=?, nama=?, kategori_id=?, harga_jual=?, harga_beli=?, stok=?, deskripsi=? WHERE id=?");
        $stmt->bind_param('ssidddi', $kode, $nama, $kategori_id, $harga_jual, $harga_beli, $stok, $deskripsi, $id);
    }
} else {
    // Insert produk baru
    $stmt = $conn->prepare("INSERT INTO produk (kode, nama, kategori_id, harga_jual, harga_beli, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssidd dis', $kode, $nama, $kategori_id, $harga_jual, $harga_beli, $stok, $deskripsi, $gambar_name);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Produk berhasil disimpan']);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
?>
