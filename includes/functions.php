<?php
/**
 * POS KASIR - Helper Functions
 * Pastikan file ini di-include di semua halaman!
 */

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function generateNoTransaksi() {
    return 'TRX-' . date('YmdHis') . '-' . mt_rand(1000, 9999);
}

function getTotalCart($conn, $cart) {
    $total = 0;
    foreach ($cart as $item) {
        $produk = $conn->query("SELECT harga_jual FROM produk WHERE id = {$item['id']}")->fetch_assoc();
        if ($produk) {
            $total += $produk['harga_jual'] * $item['qty'];
        }
    }
    return $total;
}

function getProduk($conn, $id) {
    $result = $conn->query("SELECT * FROM produk WHERE id = $id");
    return $result->fetch_assoc();
}

function getAllProduk($conn, $page = 1, $perPage = 8) {
    $offset = ($page - 1) * $perPage;
    $result = $conn->query("SELECT * FROM produk LIMIT $perPage OFFSET $offset");
    return $result;
}

function countTotalProduk($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM produk");
    $data = $result->fetch_assoc();
    return $data['total'];
}

function searchProduk($conn, $keyword, $page = 1, $perPage = 8) {
    $keyword = $conn->real_escape_string($keyword);
    $offset = ($page - 1) * $perPage;
    $result = $conn->query("SELECT * FROM produk WHERE nama LIKE '%$keyword%' OR kode LIKE '%$keyword%' LIMIT $perPage OFFSET $offset");
    return $result;
}

function countSearchProduk($conn, $keyword) {
    $keyword = $conn->real_escape_string($keyword);
    $result = $conn->query("SELECT COUNT(*) as total FROM produk WHERE nama LIKE '%$keyword%' OR kode LIKE '%$keyword%'");
    $data = $result->fetch_assoc();
    return $data['total'];
}

function renderCart($conn) {
    $cart = $_SESSION['cart'] ?? [];
    
    if (empty($cart)) {
        return '<div class="text-center py-4"><i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i><p class="text-muted">Keranjang kosong</p></div>';
    }

    $html = '<div class="cart-items">';
    $subtotal = 0;

    foreach ($cart as $idx => $item) {
        $produk = getProduk($conn, $item['id']);
        if (!$produk) continue;

        $total_item = $produk['harga_jual'] * $item['qty'];
        $subtotal += $total_item;

        $html .= '
        <div class="cart-item mb-2 p-2 border-bottom">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <strong>' . htmlspecialchars($produk['nama']) . '</strong>
                    <br><small class="text-muted">' . formatRupiah($produk['harga_jual']) . ' x ' . $item['qty'] . '</small>
                </div>
                <button class="btn btn-sm btn-danger ms-2" onclick="removeFromCart(' . $idx . ')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mt-1">
                <input type="number" class="form-control form-control-sm w-50 d-inline" 
                       value="' . $item['qty'] . '" min="1" 
                       onchange="updateQty(' . $idx . ', this.value)">
                <span class="ms-2 text-success fw-bold">' . formatRupiah($total_item) . '</span>
            </div>
        </div>';
    }

    $html .= '</div>
    <div class="cart-summary mt-3 p-3 bg-light rounded">
        <div class="d-flex justify-content-between mb-2">
            <span>Subtotal</span>
            <span id="subtotal">' . formatRupiah($subtotal) . '</span>
        </div>
        <div class="mb-2">
            <label class="form-label small">Diskon (%)</label>
            <input type="number" id="diskon_persen" class="form-control form-control-sm" value="0" min="0" max="100" onchange="hitungTotal()">
        </div>
        <div class="mb-3">
            <label class="form-label small">Pajak (%)</label>
            <input type="number" id="pajak_persen" class="form-control form-control-sm" value="10" min="0" max="100" onchange="hitungTotal()">
        </div>
        <div class="alert alert-info">
            <div class="d-flex justify-content-between mb-1">
                <span>Diskon</span>
                <span id="diskon_nominal">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span>Pajak</span>
                <span id="pajak_nominal">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between fw-bold fs-5">
                <span>Total</span>
                <span id="total_nominal">' . formatRupiah($subtotal) . '</span>
            </div>
        </div>
        <button class="btn btn-success w-100 fw-bold" onclick="checkout()">
            <i class="fas fa-credit-card"></i> BAYAR
        </button>
    </div>';

    return $html;
}

function getUserInfo($conn) {
    $user_id = $_SESSION['user_id'] ?? 0;
    $result = $conn->query("SELECT * FROM users WHERE id = $user_id");
    return $result->fetch_assoc();
}
?>
