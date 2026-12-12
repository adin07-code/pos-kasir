<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

checkLogin();
checkRole(['admin', 'manajer']);

$dari_tanggal = isset($_GET['dari']) ? $_GET['dari'] : date('Y-m-01');
$sampai_tanggal = isset($_GET['sampai']) ? $_GET['sampai'] : date('Y-m-d');

// Get Laporan Transaksi
$result = $conn->query("
    SELECT t.*, u.nama_lengkap, COUNT(td.id) as jumlah_item
    FROM transaksi t 
    LEFT JOIN users u ON t.user_id = u.id
    LEFT JOIN transaksi_detail td ON t.id = td.transaksi_id
    WHERE DATE(t.tanggal) BETWEEN '$dari_tanggal' AND '$sampai_tanggal'
    GROUP BY t.id
    ORDER BY t.tanggal DESC
");

$laporan = [];
$total_transaksi = 0;
$total_penjualan = 0;
$total_diskon = 0;

while ($row = $result->fetch_assoc()) {
    $laporan[] = $row;
    $total_transaksi += 1;
    $total_penjualan += $row['total'];
    $total_diskon += $row['diskon'];
}

// Get Top Produk
$top_produk = [];
$result = $conn->query("
    SELECT p.nama, SUM(td.qty) as total_qty, SUM(td.total) as total_harga
    FROM transaksi_detail td
    JOIN produk p ON td.produk_id = p.id
    JOIN transaksi t ON td.transaksi_id = t.id
    WHERE DATE(t.tanggal) BETWEEN '$dari_tanggal' AND '$sampai_tanggal'
    GROUP BY p.id
    ORDER BY total_qty DESC
    LIMIT 10
");

while ($row = $result->fetch_assoc()) {
    $top_produk[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - POS Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <div class="d-flex">
        <?php include 'includes/sidebar.php'; ?>

        <main style="margin-left: 250px; width: calc(100% - 250px); min-height: 100vh; background: #f5f5f5;">
            <?php include 'includes/navbar.php'; ?>

            <div class="container-fluid p-4">
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <h2 class="fw-bold mb-1">
                            <i class="fas fa-file-alt text-primary"></i> Laporan Penjualan
                        </h2>
                        <p class="text-muted">Analisis penjualan dan performa toko</p>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label for="dari" class="form-label fw-bold">Dari Tanggal</label>
                                <input type="date" id="dari" name="dari" class="form-control" value="<?= $dari_tanggal ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="sampai" class="form-label fw-bold">Sampai Tanggal</label>
                                <input type="date" id="sampai" name="sampai" class="form-control" value="<?= $sampai_tanggal ?>" required>
                            </div>
                            
                            <div class="col-md-6 d-flex flex-wrap align-items-end gap-2">
                                <button type="submit" class="btn btn-primary" title="Tampilkan Data">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                                
                                <button type="button" class="btn btn-secondary" onclick="window.print()" title="Cetak Halaman">
                                    <i class="fas fa-print"></i> Cetak
                                </button>
                                
                                <a href="export_excel.php?dari=<?= $dari_tanggal ?>&sampai=<?= $sampai_tanggal ?>" target="_blank" class="btn btn-success" title="Download Excel">
                                    <i class="fas fa-file-excel"></i> Excel
                                </a>
                                
                                <a href="export_pdf.php?dari=<?= $dari_tanggal ?>&sampai=<?= $sampai_tanggal ?>" target="_blank" class="btn btn-danger" title="Download PDF">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card bg-primary text-white">
                            <div class="stat-icon"><i class="fas fa-receipt"></i></div>
                            <div class="stat-content">
                                <h5>Total Transaksi</h5>
                                <h2><?= $total_transaksi ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card bg-success text-white">
                            <div class="stat-icon"><i class="fas fa-money-bill"></i></div>
                            <div class="stat-content">
                                <h5>Total Penjualan</h5>
                                <h2><?= formatRupiah($total_penjualan) ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card bg-warning text-white">
                            <div class="stat-icon"><i class="fas fa-percentage"></i></div>
                            <div class="stat-content">
                                <h5>Total Diskon</h5>
                                <h2><?= formatRupiah($total_diskon) ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-lg-8">
                        <div class="card shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0">Detail Transaksi</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover small align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No. Transaksi</th>
                                                <th>Tanggal</th>
                                                <th>Kasir</th>
                                                <th class="text-center">Item</th>
                                                <th class="text-end">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($laporan)): ?>
                                                <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada data transaksi</td></tr>
                                            <?php else: ?>
                                                <?php foreach ($laporan as $lap): ?>
                                                <tr>
                                                    <td><strong><?= $lap['no_transaksi'] ?></strong></td>
                                                    <td><?= date('d-m-Y H:i', strtotime($lap['tanggal'])) ?></td>
                                                    <td><?= htmlspecialchars($lap['nama_lengkap'] ?? $lap['kasir_nama'] ?? '-') ?></td>
                                                    <td class="text-center"><?= $lap['jumlah_item'] ?></td>
                                                    <td class="text-end fw-bold"><?= formatRupiah($lap['total']) ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0">Produk Terlaris</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    <?php if(empty($top_produk)): ?>
                                        <div class="text-center text-muted py-3">Belum ada data penjualan</div>
                                    <?php else: ?>
                                        <?php foreach ($top_produk as $idx => $prod): ?>
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1 fw-bold"><?= htmlspecialchars($prod['nama']) ?></h6>
                                                <small class="text-muted"><?= $prod['total_qty'] ?> terjual</small>
                                            </div>
                                            <span class="badge bg-success rounded-pill"><?= formatRupiah($prod['total_harga']) ?></span>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('page-title').textContent = 'Laporan Penjualan';
    </script>
</body>
</html>