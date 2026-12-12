<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

checkLogin();
checkRole(['admin', 'manajer']);

// Get All Produk
$result = $conn->query("
    SELECT p.*, k.nama as kategori_nama 
    FROM produk p 
    LEFT JOIN kategori k ON p.kategori_id = k.id 
    ORDER BY p.created_at DESC
");

$produk_list = [];
while ($row = $result->fetch_assoc()) {
    $produk_list[] = $row;
}

// Get Kategori
$kategori_result = $conn->query("SELECT * FROM kategori ORDER BY nama");
$kategori_list = [];
while ($row = $kategori_result->fetch_assoc()) {
    $kategori_list[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - POS Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <div class="row mb-4">
                    <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h2 class="fw-bold mb-1">
                                <i class="fas fa-boxes text-primary"></i> Manajemen Produk
                            </h2>
                            <p class="text-muted mb-0">Total Produk: <strong><?= count($produk_list) ?></strong></p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                            <i class="fas fa-plus-circle"></i> Tambah Produk
                        </button>
                    </div>
                </div>

                <!-- Tabel Produk -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Produk</th>
                                        <th>Kategori</th>
                                        <th>Harga Jual</th>
                                        <th>Harga Beli</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($produk_list as $p): ?>
                                    <tr>
                                        <td><strong><?= $p['kode'] ?></strong></td>
                                        <td><?= htmlspecialchars($p['nama']) ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= htmlspecialchars($p['kategori_nama'] ?? '-') ?></span>
                                        </td>
                                        <td><?= formatRupiah($p['harga_jual']) ?></td>
                                        <td><?= formatRupiah($p['harga_beli']) ?></td>
                                        <td>
                                            <?php if ($p['stok'] < 10): ?>
                                                <span class="badge bg-danger"><?= $p['stok'] ?></span>
                                            <?php elseif ($p['stok'] < 20): ?>
                                                <span class="badge bg-warning"><?= $p['stok'] ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-success"><?= $p['stok'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" title="Edit" 
                                                    onclick="editProduk(<?= htmlspecialchars(json_encode($p)) ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" title="Hapus"
                                                    onclick="deleteProduk(<?= $p['id'] ?>, '<?= htmlspecialchars($p['nama']) ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Tambah/Edit Produk -->
    <div class="modal fade" id="modalTambahProduk" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modal-title">Tambah Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formProduk" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" id="produk_id" name="id" value="">

                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode Produk</label>
                            <input type="text" class="form-control" id="kode" name="kode" required>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kategori_id" class="form-label">Kategori</label>
                                <select class="form-select" id="kategori_id" name="kategori_id">
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategori_list as $kat): ?>
                                    <option value="<?= $kat['id'] ?>"><?= htmlspecialchars($kat['nama']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control" id="stok" name="stok" value="0" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="harga_beli" class="form-label">Harga Beli (Rp)</label>
                                <input type="number" class="form-control" id="harga_beli" name="harga_beli" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="harga_jual" class="form-label">Harga Jual (Rp)</label>
                                <input type="number" class="form-control" id="harga_jual" name="harga_jual" step="0.01" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Produk</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG (Max: 5MB)</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.getElementById('page-title').textContent = 'Manajemen Produk';

    // Edit Produk
    function editProduk(produk) {
        document.getElementById('modal-title').textContent = 'Edit Produk';
        document.getElementById('produk_id').value = produk.id;
        document.getElementById('kode').value = produk.kode;
        document.getElementById('nama').value = produk.nama;
        document.getElementById('kategori_id').value = produk.kategori_id || '';
        document.getElementById('stok').value = produk.stok;
        document.getElementById('harga_beli').value = produk.harga_beli;
        document.getElementById('harga_jual').value = produk.harga_jual;
        document.getElementById('deskripsi').value = produk.deskripsi || '';

        new bootstrap.Modal(document.getElementById('modalTambahProduk')).show();
    }

    // Delete Produk
    function deleteProduk(id, nama) {
        if (confirm('Yakin hapus produk "' + nama + '"?')) {
            $.post('api/delete_produk.php', { id: id }, function(response) {
                let data = JSON.parse(response);
                if (data.success) {
                    alert('Produk berhasil dihapus');
                    location.reload();
                } else {
                    alert('Gagal menghapus produk');
                }
            });
        }
    }

    // Save Produk
    document.getElementById('formProduk').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        
        $.ajax({
            url: 'api/save_produk.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                let data = JSON.parse(response);
                if (data.success) {
                    alert('Produk berhasil disimpan');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            }
        });
    });

    // Reset form saat modal ditutup
    document.getElementById('modalTambahProduk').addEventListener('hidden.bs.modal', function() {
        document.getElementById('modal-title').textContent = 'Tambah Produk';
        document.getElementById('formProduk').reset();
        document.getElementById('produk_id').value = '';
    });
    </script>
</body>
</html>
