<?php
// 1. Panggil Config dulu
require_once 'includes/config.php';

// 2. Cek Status Session (SOLUSI ERROR "Ignoring session_start")
// Kita hanya jalankan session_start jika belum aktif.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. Jika user sudah login, lempar ke dashboard sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'kasir') {
        header("Location: dashboard_kasir.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}

$error = '';

// 4. Proses Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi!';
    } else {
        // Enkripsi password dengan SHA-256
        $password_hash = hash('sha256', $password);

        // Query ke database menggunakan Prepared Statement (Aman)
        $stmt = $conn->prepare("SELECT id, username, password, nama_lengkap, role, status FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Cek Password
            if ($password_hash === $user['password']) {
                // Cek Status Aktif/Tidak
                if ($user['status'] !== 'aktif') {
                    $error = 'Akun dinonaktifkan. Hubungi Admin.';
                } else {
                    // LOGIN BERHASIL -> Set Session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                    $_SESSION['user_role'] = $user['role'];

                    // REDIRECT SESUAI ROLE
                    if ($user['role'] === 'kasir') {
                        header("Location: dashboard_kasir.php");
                    } else {
                        header("Location: dashboard.php");
                    }
                    exit;
                }
            } else {
                $error = 'Password salah! Coba lagi.';
            }
        } else {
            $error = 'Username tidak ditemukan.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - POS Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 16px 0;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .login-wrapper {
            width: 100%;
            padding: 15px;
            display: flex;
            justify-content: center;
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            position: relative;
        }

        .login-header {
            background: linear-gradient(to right, #764ba2, #667eea);
            padding: 30px 20px;
            text-align: center;
            color: white;
        }

        .login-header h2 {
            font-weight: 800;
            margin: 0;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .login-header p {
            font-size: 0.9rem;
            margin-top: 5px;
            opacity: 0.9;
        }

        .login-body {
            padding: 40px 30px;
        }

        .form-control {
            height: 46px;
            font-size: 16px;
            border-radius: 8px;
            padding-left: 15px;
            border-left: none;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #dee2e6;
        }

        .input-group-text {
            background: #f8f9fa;
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
            border-right: none;
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
            border-radius: 8px;
        }

        .btn-login {
            background: linear-gradient(to right, #667eea, #764ba2);
            border: none;
            height: 45px;
            border-radius: 8px;
            font-weight: bold;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
            background: linear-gradient(to right, #764ba2, #667eea);
        }

        .demo-account {
            margin-top: 25px;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            border: 1px dashed #ced4da;
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .demo-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .demo-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .role-badge {
            font-weight: bold;
            color: #555;
            min-width: 70px;
        }

        @media (max-width: 576px) {
            .login-header {
                padding: 22px 16px;
            }
            .login-header .fa-3x {
                font-size: 2.2rem;
            }
            .login-header h2 {
                font-size: 1.45rem;
            }
            .login-body {
                padding: 24px 18px;
            }
            .demo-account {
                margin-top: 18px;
                padding: 12px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-cash-register fa-3x mb-2"></i>
            <h2>POS KASIR</h2>
            <p>Sistem Penjualan & Inventori Toko</p>
        </div>

        <div class="login-body">
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div><?= $error ?></div>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary small">USERNAME</label>
                    <div class="input-group">
                        <span class="input-group-text text-muted"><i class="fas fa-user"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Masukan username" required autocomplete="off" autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary small">PASSWORD</label>
                    <div class="input-group">
                        <span class="input-group-text text-muted"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Masukan password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-login text-white">
                    MASUK SEKARANG <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="demo-account">
                <div class="text-center fw-bold text-primary mb-2 text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Akun Demo Tersedia</div>
                
                <div class="demo-item">
                    <span class="role-badge"><i class="fas fa-user-shield text-danger"></i> Admin</span>
                    <span>admin / admin123</span>
                </div>
                <div class="demo-item">
                    <span class="role-badge"><i class="fas fa-cash-register text-success"></i> Kasir</span>
                    <span>kasir / kasir123</span>
                </div>
                <div class="demo-item">
                    <span class="role-badge"><i class="fas fa-user-tie text-warning"></i> Manajer</span>
                    <span>manajer / manajer123</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>