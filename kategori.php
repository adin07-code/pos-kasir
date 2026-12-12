<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

checkLogin();
checkRole(['admin', 'manajer']);

// Proses Tambah Kategori
if (isset($_POST['add_kategori'])) {
    // Sesuaikan dengan nama kolom di database Anda: 'nama'
    $nama = $conn->real_escape_string($_POST['nama']);
    
    if(!empty($nama)){
        $conn->query("INSERT INTO kategori (nama) VALUES ('$nama')");
        header("Location: kategori.php");
        exit;
    }
}

// Proses Hapus Kategori
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM kategori WHERE id = $id");
    header("Location: kategori.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - POS Kasir</title>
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
                        <h2 class="fw-bold mb-1"><i class="fas fa-tags text-primary"></i> Kategori Produk</h2>
                        <p class="text-muted">Kelompokkan produk agar lebih rapi</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Tambah Baru</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Kategori</label>
                                        <input type="text" name="nama" class="form-control" required placeholder="Contoh: Snack, Minuman...">
                                    </div>
                                    <button type="submit" name="add_kategori" class="btn btn-primary w-100">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Daftar Kategori</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Kategori</th>
                                            <th>Dibuat Pada</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        $result = $conn->query("SELECT * FROM kategori ORDER BY id DESC");
                                        while($row = $result->fetch_assoc()):
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td class="fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                                            <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                            <td class="text-end">
                                                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus kategori ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>document.getElementById('page-title').textContent = 'Kategori Produk';</script>
</body>
</html>