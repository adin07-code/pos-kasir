<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

checkLogin();
checkRole(['kasir', 'admin', 'manajer']);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';

if (!empty($search)) {
    $result = searchProduk($conn, $search, $page, 8);
    $totalProduk = countSearchProduk($conn, $search);
} else {
    $result = getAllProduk($conn, $page, 8);
    $totalProduk = countTotalProduk($conn);
}

$totalPages = ceil($totalProduk / 8);
$cart = $_SESSION['cart'] ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan - POS Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main style="margin-left: 250px; width: calc(100% - 250px); min-height: 100vh; background: #f5f5f5;">
            <!-- Navbar -->
            <?php include 'includes/navbar.php'; ?>

            <!-- Page Content -->
            <div class="container-fluid p-4">
                <div class="row g-3">
                    <!-- Bagian Produk (Kiri) -->
                    <div class="col-lg-8">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-boxes"></i> Daftar Produk</h5>
                            </div>
                            <div class="card-body">
                                <!-- Search -->
                                <form method="GET" class="mb-3">
                                    <div class="input-group">
                                        <input type="text" name="search" class="form-control" 
                                               placeholder="Cari nama atau kode produk..." 
                                               value="<?= htmlspecialchars($search) ?>">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                        <?php if (!empty($search)): ?>
                                            <a href="penjualan.php" class="btn btn-secondary">Reset</a>
                                        <?php endif; ?>
                                    </div>
                                </form>

                                <!-- Grid Produk -->
                                <div class="row g-2 g-md-3" id="produk-grid">
                                    <?php while ($produk = $result->fetch_assoc()): ?>
                                        <div class="col-6 col-md-4 col-xl-3">
                                            <div class="card h-100 product-card shadow-sm">
                                                <div class="product-image" style="height: 128px; overflow: hidden; background: #f5f5f5;">
                                                    <?php if (!empty($produk['gambar']) && file_exists("assets/uploads/" . $produk['gambar'])): ?>
                                                        <img src="assets/uploads/<?= htmlspecialchars($produk['gambar']) ?>" 
                                                             class="card-img-top" style="height: 100%; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="d-flex align-items-center justify-content-center h-100 bg-secondary text-white">
                                                            <i class="fas fa-image"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="card-body d-flex flex-column">
                                                    <h6 class="card-title text-truncate" title="<?= htmlspecialchars($produk['nama']) ?>">
                                                        <?= htmlspecialchars($produk['nama']) ?>
                                                    </h6>
                                                    <p class="card-text text-muted small mb-2">
                                                        <?= $produk['kode'] ?>
                                                    </p>
                                                    <p class="card-text text-success fw-bold mb-2">
                                                        <?= formatRupiah($produk['harga_jual']) ?>
                                                    </p>
                                                    <p class="card-text text-warning small mb-3">
                                                        Stok: <strong><?= $produk['stok'] ?></strong>
                                                    </p>
                                                    <?php if ($produk['stok'] > 0): ?>
                                                        <button class="btn btn-sm btn-primary w-100 mt-auto" 
                                                                onclick="addToCart(<?= $produk['id'] ?>)">
                                                            <i class="fas fa-plus-circle"></i> Tambah
                                                        </button>
                                                    <?php else: ?>
                                                        <button class="btn btn-sm btn-secondary w-100 mt-auto" disabled>
                                                            Stok Habis
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>

                                <!-- Pagination -->
                                <?php if ($totalPages > 1): ?>
                                    <nav class="mt-4">
                                        <ul class="pagination pagination-sm flex-wrap justify-content-center gap-1">
                                            <?php if ($page > 1): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=1<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>">
                                                        &laquo; Awal
                                                    </a>
                                                </li>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?= $page - 1 ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>">
                                                        Sebelumnya
                                                    </a>
                                                </li>
                                            <?php endif; ?>

                                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                                    <a class="page-link" href="?page=<?= $i ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>">
                                                        <?= $i ?>
                                                    </a>
                                                </li>
                                            <?php endfor; ?>

                                            <?php if ($page < $totalPages): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?= $page + 1 ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>">
                                                        Selanjutnya
                                                    </a>
                                                </li>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?= $totalPages ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>">
                                                        Akhir &raquo;
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Keranjang (Kanan) -->
                    <div class="col-lg-4">
                        <div class="card sticky-top shadow-sm" style="top: 100px;">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h5>
                            </div>
                            <div class="card-body" id="cart-container" style="max-height: 600px; overflow-y: auto;">
                                <?php echo renderCart($conn); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Pembayaran -->
    <div class="modal fade" id="modalBayar" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Pembayaran Berhasil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modal-body-content"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal" onclick="location.reload()">
                        Transaksi Baru
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>

    <script>
    document.getElementById('page-title').textContent = 'Penjualan';
    </script>
</body>
</html>
