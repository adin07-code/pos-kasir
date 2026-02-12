<?php
// 1. Mulai session (wajib ada untuk mengakses data sesi yang akan dihapus)
session_start();

// 2. Kosongkan semua variabel session di server
$_SESSION = array();

// 3. Hapus cookie session dari browser (Pembersihan total)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Hancurkan session sepenuhnya
session_destroy();

// 5. Redirect ke halaman Login
// Menggunakan "login.php" saja (Relative Path) lebih aman daripada BASE_URL
// karena otomatis mencari file di folder yang sama.
header("Location: login.php");
exit;
?>