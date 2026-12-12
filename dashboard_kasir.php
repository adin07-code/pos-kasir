<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

checkLogin();

// Pastikan yang akses cuma Kasir (Admin/Manajer dilempar ke dashboard utama)
if ($_SESSION['user_role'] !== 'kasir') {
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// 1. Hitung Penjualan KASIR INI Hari Ini
$query = "SELECT COUNT(*) as total_trx, SUM(total) as omzet 
          FROM transaksi 
          WHERE user_id = '$user_id' AND DATE(tanggal) = '$today'";
$result = $conn->query($query);
$stats = $result->fetch_assoc();

// 2. Ambil 5 Transaksi Terakhir milik KASIR INI
$query_trx = "SELECT * FROM transaksi 
              WHERE user_id = '$user_id' 
              ORDER BY tanggal DESC LIMIT 5";
$recent_trx = $conn->query($query_trx);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <div class="d-flex">
        <?php include 'includes/sidebar.php'; ?>

        <main style="margin-left: 250px; width: calc(100% - 250px); min-height: 100vh; background: #f0f2f5;">
            <?php include 'includes/navbar.php'; ?>
            
            <div class="container-fluid p-4">
                
                <div class="card shadow-sm border-0 mb-4 bg-primary text-white" style="background: linear-gradient(45deg, #667eea, #764ba2);">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="fw-bold mb-1">Halo, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>! 👋</h2>
                            <p class="mb-0 opacity-75">Selamat bekerja, semoga hari ini menyenangkan!</p>
                        </div>
                        <div class="d-none d-md-block">
                            <i class="fas fa-cash-register fa-4x opacity-50"></i>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <a href="penjualan.php" class="card shadow-sm border-0 h-100 text-decoration-none hover-scale">
                            <div class="card-body d-flex align-items-center justify-content-center flex-column py-5">
                                <div class="icon-circle bg-success bg-opacity-10 text-success mb-3 p-4 rounded-circle">
                                    <i class="fas fa-shopping-cart fa-3x"></i>
                                </div>
                                <h3 class="fw-bold text-dark">TRANSAKSI BARU</h3>
                                <p class="text-muted">Masuk ke halaman kasir</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <div class="row h-100">
                            <div class="col-12 mb-3">
                                <div class="card shadow-sm border-0 h-100 bg-white">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="bg-primary text-white rounded p-3 me-3">
                                            <i class="fas fa-receipt fa-2x"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Transaksi Saya (Hari Ini)</div>
                                            <h3 class="fw-bold mb-0"><?= $stats['total_trx'] ?></h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card shadow-sm border-0 h-100 bg-white">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="bg-warning text-white rounded p-3 me-3">
                                            <i class="fas fa-money-bill-wave fa-2x"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Uang Masuk (Hari Ini)</div>
                                            <h4 class="fw-bold mb-0 text-success"><?= formatRupiah($stats['omzet'] ?? 0) ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-history text-primary"></i> Riwayat Transaksi Anda</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">No Transaksi</th>
                                        <th>Jam</th>
                                        <th>Total</th>
                                        <th>Pembayaran</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($recent_trx->num_rows > 0): ?>
                                        <?php while($row = $recent_trx->fetch_assoc()): ?>
                                        <tr>
                                            <td class="ps-4 fw-bold text-primary"><?= $row['no_transaksi'] ?></td>
                                            <td><?= date('H:i', strtotime($row['tanggal'])) ?></td>
                                            <td class="fw-bold"><?= formatRupiah($row['total']) ?></td>
                                            <td>Rp <?= number_format($row['bayar'], 0,',','.') ?></td>
                                            <td><span class="badge bg-success rounded-pill">Selesai</span></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada transaksi hari ini.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .hover-scale { transition: transform 0.2s; }
        .hover-scale:hover { transform: scale(1.02); background-color: #f8f9fa; }
    </style>
</body>
</html>