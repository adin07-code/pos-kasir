<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

checkLogin();

// Get Statistics
$today = date('Y-m-d');
$month = date('Y-m');

// 1. Total Penjualan Hari Ini
$result = $conn->query("
    SELECT COUNT(*) as total_transaksi, SUM(total) as total_penjualan 
    FROM transaksi 
    WHERE DATE(tanggal) = '$today'
");
$today_stats = $result->fetch_assoc();

// 2. Total Penjualan Bulan Ini
$result = $conn->query("
    SELECT COUNT(*) as total_transaksi, SUM(total) as total_penjualan 
    FROM transaksi 
    WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$month'
");
$month_stats = $result->fetch_assoc();

// 3. Total Produk
$result = $conn->query("SELECT COUNT(*) as total FROM produk");
$total_produk = $result->fetch_assoc()['total'];

// 4. Total Stok
$result = $conn->query("SELECT SUM(stok) as total FROM produk");
$total_stok = $result->fetch_assoc()['total'] ?? 0;

// 5. Produk Stok Rendah (< 10) - Untuk Angka Statistik
$result = $conn->query("SELECT COUNT(*) as total FROM produk WHERE stok < 10");
$stok_rendah = $result->fetch_assoc()['total'];

// 6. List Produk Stok Menipis (<= 5) - Untuk Daftar di Kanan Bawah
$query_low_stock = "SELECT * FROM produk WHERE stok <= 5 ORDER BY stok ASC LIMIT 5";
$result_low_stock = $conn->query($query_low_stock);
$list_stok_menipis = [];
while($row = $result_low_stock->fetch_assoc()){
    $list_stok_menipis[] = $row;
}

// 7. Transaksi Terakhir
$result = $conn->query("
    SELECT t.*, u.nama_lengkap 
    FROM transaksi t 
    LEFT JOIN users u ON t.user_id = u.id 
    ORDER BY t.tanggal DESC 
    LIMIT 5
");
$recent_transaksi = [];
while ($row = $result->fetch_assoc()) {
    $recent_transaksi[] = $row;
}

// 8. Chart Data - Penjualan 7 Hari Terakhir
$chart_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $result = $conn->query("SELECT SUM(total) as total FROM transaksi WHERE DATE(tanggal) = '$date'");
    $data = $result->fetch_assoc();
    $chart_data[date('d M', strtotime($date))] = (int)($data['total'] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - POS Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
</head>
<body>
    <div class="d-flex">
        <?php include 'includes/sidebar.php'; ?>

        <main style="margin-left: 250px; width: calc(100% - 250px); min-height: 100vh; background: #f5f5f5;">
            <?php include 'includes/navbar.php'; ?>

            <div class="container-fluid p-4">
                <div class="row mb-4">
                    <div class="col-12">
                        <h2 class="fw-bold mb-1">
                            <i class="fas fa-chart-line text-primary"></i> Dashboard
                        </h2>
                        <p class="text-muted">Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong></p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stat-card bg-primary text-white">
                            <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                            <div class="stat-content">
                                <h5>Penjualan Hari Ini</h5>
                                <h2><?= formatRupiah($today_stats['total_penjualan'] ?? 0) ?></h2>
                                <p class="small"><?= $today_stats['total_transaksi'] ?> transaksi</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stat-card bg-success text-white">
                            <div class="stat-icon"><i class="fas fa-chart-bar"></i></div>
                            <div class="stat-content">
                                <h5>Penjualan Bulan Ini</h5>
                                <h2><?= formatRupiah($month_stats['total_penjualan'] ?? 0) ?></h2>
                                <p class="small"><?= $month_stats['total_transaksi'] ?> transaksi</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stat-card bg-warning text-white">
                            <div class="stat-icon"><i class="fas fa-boxes"></i></div>
                            <div class="stat-content">
                                <h5>Total Produk</h5>
                                <h2><?= $total_produk ?></h2>
                                <p class="small">Produk tersedia</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stat-card bg-info text-white">
                            <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
                            <div class="stat-content">
                                <h5>Total Stok</h5>
                                <h2><?= $total_stok ?></h2>
                                <p class="small">
                                    <?php if ($stok_rendah > 0): ?>
                                        <span class="badge bg-danger"><?= $stok_rendah ?> Stok Rendah</span>
                                    <?php else: ?>
                                        Stok normal
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-lg-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-line text-primary"></i> Grafik Penjualan 7 Hari Terakhir
                                </h5>
                            </div>
                            <div class="card-body">
                                <div style="height: 350px; width: 100%;">
                                    <canvas id="chartPenjualan"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-history text-info"></i> Transaksi Terakhir
                                </h5>
                                <a href="laporan.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-3">No. Transaksi</th>
                                                <th>Tanggal</th>
                                                <th>Kasir</th>
                                                <th>Total</th>
                                                <th class="text-end pe-3">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_transaksi as $trx): ?>
                                            <tr>
                                                <td class="ps-3"><strong><?= $trx['no_transaksi'] ?></strong></td>
                                                <td><?= date('d/m/y H:i', strtotime($trx['tanggal'])) ?></td>
                                                <td><?= htmlspecialchars($trx['nama_lengkap'] ?? $trx['kasir_nama'] ?? '-') ?></td>
                                                <td><strong><?= formatRupiah($trx['total']) ?></strong></td>
                                                <td class="text-end pe-3">
                                                    <span class="badge bg-success">Selesai</span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="card shadow-sm h-100 border-warning">
                            <div class="card-header bg-warning bg-opacity-10 border-warning d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-warning-emphasis">
                                    <i class="fas fa-exclamation-triangle"></i> Stok Menipis
                                </h5>
                                <?php if(count($list_stok_menipis) > 0): ?>
                                    <span class="badge bg-danger rounded-pill"><?= count($list_stok_menipis) ?> Item</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    <?php if (count($list_stok_menipis) > 0): ?>
                                        <?php foreach ($list_stok_menipis as $item): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <div style="width: 40px; height: 40px; background: #f8f9fa; border-radius: 5px; overflow: hidden; margin-right: 10px; display: flex; align-items: center; justify-content: center;">
                                                    <?php if(!empty($item['gambar']) && file_exists('uploads/'.$item['gambar'])): ?>
                                                        <img src="uploads/<?= $item['gambar'] ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                    <?php else: ?>
                                                        <i class="fas fa-box text-muted"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark small"><?= htmlspecialchars($item['nama_produk'] ?? $item['nama']) ?></div>
                                                    <div class="text-muted" style="font-size: 0.75rem;">Kode: <?= $item['kode'] ?></div>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-danger"><?= $item['stok'] ?></span>
                                                <div class="text-muted" style="font-size: 0.7rem;">Sisa</div>
                                            </div>
                                        </li>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <li class="list-group-item text-center py-5 text-muted">
                                            <i class="fas fa-check-circle text-success fa-3x mb-3"></i><br>
                                            Stok Aman! Tidak ada barang menipis.
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                            <div class="card-footer bg-white border-top-0 text-center">
                                <a href="produk.php" class="btn btn-sm btn-link text-decoration-none">Kelola Stok Produk &rarr;</a>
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
    // Chart Penjualan
    const chartData = <?= json_encode($chart_data) ?>;
    const ctx = document.getElementById('chartPenjualan').getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: Object.keys(chartData),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: Object.values(chartData),
                fill: true,
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderColor: '#667eea',
                borderWidth: 2,
                pointRadius: 5,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // PENTING: Agar tinggi mengikuti container div (350px)
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    // Set page title
    document.getElementById('page-title').textContent = 'Dashboard';
    </script>
</body>
</html>