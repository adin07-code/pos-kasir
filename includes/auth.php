<?php
// Pastikan session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check apakah user sudah login
 */
if (!function_exists('checkLogin')) {
    function checkLogin() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "login.php");
            exit;
        }
    }
}

/**
 * Check Role User
 */
if (!function_exists('checkRole')) {
    function checkRole($allowed_roles = []) {
        // Cek login dulu
        if (!isset($_SESSION['user_role'])) {
            header("Location: " . BASE_URL . "login.php");
            exit;
        }

        // Cek apakah role user ada di daftar yang diizinkan
        if (!empty($allowed_roles) && !in_array($_SESSION['user_role'], $allowed_roles)) {
            // Jika role tidak sesuai, lempar ke dashboard atau halaman error
            header("Location: " . BASE_URL . "dashboard.php");
            exit;
        }
    }
}

/**
 * Get User Info (DIPERBAIKI: Menggunakan Prepared Statement untuk keamanan)
 */
if (!function_exists('getUserInfo')) {
    function getUserInfo($conn) {
        $user_id = $_SESSION['user_id'] ?? 0;
        
        // Menggunakan Prepared Statement (Lebih Aman)
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id); // "i" artinya integer
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }
}

/**
 * Logout User (DIPERBAIKI: Membersihkan sesi sepenuhnya)
 */
if (!function_exists('logoutUser')) {
    function logoutUser() {
        // Kosongkan semua variabel session
        $_SESSION = [];

        // Hapus cookie session jika ada
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Hancurkan session
        session_destroy();
        
        header("Location: " . BASE_URL . "login.php");
        exit;
    }
}
?>