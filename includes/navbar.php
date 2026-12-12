<?php
// BAGIAN REQUIRE DIHAPUS
// Karena file ini dipanggil oleh dashboard.php yang sudah punya koneksi database.
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom sticky-top">
    <div class="container-fluid">
        <button class="btn btn-outline-primary me-3 d-lg-none" type="button" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        <span class="navbar-brand fw-bold">
            <span id="page-title">Dashboard</span>
        </span>

        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-muted small d-none d-md-inline">
                <i class="fas fa-calendar-alt"></i> <span id="current-date"></span>
            </span>

            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" type="button" 
                        id="userDropdown" data-bs-toggle="dropdown">
                    <div class="user-avatar" style="width: 35px; height: 35px; border-radius: 50%; background: #667eea; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                        <?= strtoupper(substr($_SESSION['nama_lengkap'] ?? 'A', 0, 1)) ?>
                    </div>
                    <div class="text-start d-none d-md-block">
                        <div class="small">
                            <strong><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User') ?></strong>
                        </div>
                        <div class="text-muted small"><?= ucfirst($_SESSION['user_role'] ?? 'guest') ?></div>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-user-circle"></i> Profile</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-key"></i> Ubah Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<script>
// Script untuk menampilkan tanggal & waktu realtime
const updateTime = () => {
    const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    document.getElementById('current-date').textContent = new Date().toLocaleDateString('id-ID', options);
};
updateTime();
setInterval(updateTime, 60000); // Update setiap menit

// Toggle Sidebar Mobile + Backdrop
const sidebarEl = document.querySelector('.sidebar');
const backdropEl = document.getElementById('sidebarBackdrop');
const closeSidebar = () => {
    sidebarEl?.classList.remove('show');
    backdropEl?.classList.remove('show');
    document.body.style.overflow = '';
};
const openSidebar = () => {
    sidebarEl?.classList.add('show');
    backdropEl?.classList.add('show');
    document.body.style.overflow = 'hidden';
};

document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    if (sidebarEl?.classList.contains('show')) {
        closeSidebar();
    } else {
        openSidebar();
    }
});
document.getElementById('sidebarCloseBtn')?.addEventListener('click', closeSidebar);
backdropEl?.addEventListener('click', closeSidebar);
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeSidebar();
});
document.querySelectorAll('.sidebar .nav-item').forEach((link) => {
    link.addEventListener('click', () => {
        if (window.innerWidth <= 992) closeSidebar();
    });
});
</script>