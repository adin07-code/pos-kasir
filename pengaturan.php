<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

checkLogin();
checkRole(['admin', 'manajer']); // Kasir tidak boleh akses ini

// Ambil data pengaturan saat ini
$query = "SELECT * FROM pengaturan LIMIT 1";
$result = $conn->query($query);
$toko = $result->fetch_assoc();

$success = '';
$error = '';

// Proses Simpan Data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama   = $conn->real_escape_string($_POST['nama_toko']);
    $alamat = $conn->real_escape_string($_POST['alamat_toko']);
    $telp   = $conn->real_escape_string($_POST['no_telp']);
    $footer = $conn->real_escape_string($_POST['footer_struk']);

    // Update Database
    $update = "UPDATE pengaturan SET 
               nama_toko = '$nama', 
               alamat_toko = '$alamat', 
               no_telp = '$telp', 
               footer_struk = '$footer' 
               WHERE id = " . $toko['id'];

    if ($conn->query($update)) {
        $success = "Pengaturan berhasil disimpan!";
        // Refresh data agar tampilan terupdate
        $result = $conn->query($query);
        $toko = $result->fetch_assoc();
    } else {
        $error = "Gagal menyimpan: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Toko - POS Kasir</title>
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
                <div class="row mb-4">
                    <div class="col-12">
                        <h2 class="fw-bold mb-1">
                            <i class="fas fa-cogs text-primary"></i> Pengaturan Toko
                        </h2>
                        <p class="text-muted">Kelola informasi toko untuk struk dan laporan</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0">Informasi Umum</h5>
                            </div>
                            <div class="card-body">
                                <?php if ($success): ?>
                                    <div class="alert alert-success alert-dismissible fade show">
                                        <i class="fas fa-check-circle me-2"></i> <?= $success ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <?php if ($error): ?>
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <form method="POST" action="">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nama Toko</label>
                                        <input type="text" name="nama_toko" class="form-control" value="<?= htmlspecialchars($toko['nama_toko']) ?>" required>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Nomor Telepon / HP</label>
                                            <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($toko['no_telp']) ?>" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Alamat Lengkap</label>
                                        <textarea name="alamat_toko" class="form-control" rows="3" required><?= htmlspecialchars($toko['alamat_toko']) ?></textarea>
                                        <div class="form-text">Alamat ini akan muncul di header struk belanja.</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Footer Struk (Catatan Bawah)</label>
                                        <input type="text" name="footer_struk" class="form-control" value="<?= htmlspecialchars($toko['footer_struk']) ?>">
                                        <div class="form-text">Contoh: "Barang yang sudah dibeli tidak dapat dikembalikan"</div>
                                    </div>

                                    <hr>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0">Preview Header Struk</h5>
                            </div>
                            <div class="card-body text-center bg-light font-monospace p-4">
                                <div class="bg-white p-3 shadow-sm border border-secondary border-opacity-25" style="max-width: 300px; margin: 0 auto;">
                                    <h5 class="fw-bold mb-1 text-uppercase"><?= htmlspecialchars($toko['nama_toko']) ?></h5>
                                    <p class="small mb-1"><?= htmlspecialchars($toko['alamat_toko']) ?></p>
                                    <p class="small mb-3">Telp: <?= htmlspecialchars($toko['no_telp']) ?></p>
                                    <div class="border-top border-bottom border-dark border-2 py-1 my-2 text-start">
                                        <small>NO: TRX-20260124-001</small>
                                    </div>
                                    <div class="text-start py-2">
                                        <small>Item A (x1) ... Rp 10.000</small><br>
                                        <small>Item B (x2) ... Rp 20.000</small>
                                    </div>
                                    <div class="border-top border-dark border-1 pt-2 mt-2">
                                        <p class="small mb-0 fw-bold">TOTAL: Rp 30.000</p>
                                    </div>
                                    <div class="mt-3 pt-2 border-top border-dark border-1 border-dashed">
                                        <small class="text-muted fst-italic"><?= htmlspecialchars($toko['footer_struk']) ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>document.getElementById('page-title').textContent = 'Pengaturan Toko';</script>
</body>
</html>