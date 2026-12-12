<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

checkLogin();
checkRole(['admin']); // Hanya ADMIN yang boleh akses halaman ini

// Proses Tambah User
if (isset($_POST['add_user'])) {
    $nama = $conn->real_escape_string($_POST['nama']);
    $user = $conn->real_escape_string($_POST['username']);
    // Password di-hash pakai SHA256 biar aman
    $pass = hash('sha256', $_POST['password']); 
    $role = $_POST['role'];

    // Cek username kembar
    $cek = $conn->query("SELECT id FROM users WHERE username = '$user'");
    if($cek->num_rows > 0){
        echo "<script>alert('Username sudah dipakai!');</script>";
    } else {
        $conn->query("INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama', '$user', '$pass', '$role')");
        header("Location: users.php");
        exit;
    }
}

// Proses Hapus User
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if ($id != $_SESSION['user_id']) { // Cegah hapus diri sendiri
        $conn->query("DELETE FROM users WHERE id = $id");
    }
    header("Location: users.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - POS Kasir</title>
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
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h2 class="fw-bold mb-1"><i class="fas fa-users text-primary"></i> Data Pengguna</h2>
                        <p class="text-muted mb-0">Kelola akun Admin, Manajer, dan Kasir</p>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddUser">
                        <i class="fas fa-plus-circle me-1"></i> Tambah User
                    </button>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Lengkap</th>
                                        <th>Username</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $result = $conn->query("SELECT * FROM users ORDER BY role ASC");
                                    while($row = $result->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                        <td><?= htmlspecialchars($row['username']) ?></td>
                                        <td>
                                            <?php 
                                            $badge = match($row['role']) {
                                                'admin' => 'bg-danger',
                                                'manajer' => 'bg-warning text-dark',
                                                default => 'bg-primary'
                                            };
                                            ?>
                                            <span class="badge <?= $badge ?> rounded-pill px-3"><?= ucfirst($row['role']) ?></span>
                                        </td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                        <td class="text-end">
                                            <?php if($row['id'] != $_SESSION['user_id']): ?>
                                            <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus user <?= $row['username'] ?>?')">
                                                <i class="fas fa-trash-alt"></i> Hapus
                                            </a>
                                            <?php else: ?>
                                                <span class="text-muted small fst-italic">Akun Saya</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="modal fade" id="modalAddUser" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required placeholder="Misal: Budi Santoso">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username (untuk Login)</label>
                            <input type="text" name="username" class="form-control" required placeholder="Tanpa spasi">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role / Jabatan</label>
                            <select name="role" class="form-select">
                                <option value="kasir">Kasir</option>
                                <option value="manajer">Manajer</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="add_user" class="btn btn-primary">Simpan User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>document.getElementById('page-title').textContent = 'Data Pengguna';</script>
</body>
</html>