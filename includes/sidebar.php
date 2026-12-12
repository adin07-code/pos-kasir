<?php
/**
 * SIDEBAR FULL FEATURE
 * Mencakup: Dashboard, Penjualan, Produk, Kategori, Users, Laporan, Pengaturan
 */

$current_page = basename($_SERVER['PHP_SELF']);
$user_role = $_SESSION['user_role'] ?? '';
?>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
<aside class="sidebar" id="appSidebar">
    <div class="sidebar-header d-flex align-items-center justify-content-between">
        <div class="logo-section">
            <i class="fas fa-cash-register"></i>
            <h3>POS KASIR</h3>
        </div>
        <button type="button" class="btn btn-sm text-white sidebar-close-btn" id="sidebarCloseBtn" aria-label="Tutup menu" style="display: none; background: rgba(255,255,255,0.16); border: none; width: 34px; height: 34px; align-items: center; justify-content: center; border-radius: 8px;">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <nav class="sidebar-nav">
        
        <a href="dashboard.php" class="nav-item <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-line"></i> <span>Dashboard</span>
        </a>

        <?php if (in_array($user_role, ['kasir', 'admin', 'manajer'])): ?>
        <a href="penjualan.php" class="nav-item <?= $current_page === 'penjualan.php' ? 'active' : '' ?>">
            <i class="fas fa-shopping-cart"></i> <span>Penjualan</span>
        </a>
        <?php endif; ?>

        <?php if (in_array($user_role, ['admin', 'manajer'])): ?>
            
            <div class="nav-label text-white-50 small px-4 mt-4 mb-2 fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">MANAJEMEN</div>
            
            <a href="produk.php" class="nav-item <?= $current_page === 'produk.php' ? 'active' : '' ?>">
                <i class="fas fa-boxes"></i> <span>Data Produk</span>
            </a>
            
            <a href="kategori.php" class="nav-item <?= $current_page === 'kategori.php' ? 'active' : '' ?>">
                <i class="fas fa-tags"></i> <span>Kategori Produk</span>
            </a>

            <?php if ($user_role === 'admin'): ?>
            <a href="users.php" class="nav-item <?= $current_page === 'users.php' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> <span>Kelola Pengguna</span>
            </a>
            <?php endif; ?>

            <a href="laporan.php" class="nav-item <?= $current_page === 'laporan.php' ? 'active' : '' ?>">
                <i class="fas fa-file-alt"></i> <span>Laporan Penjualan</span>
            </a>

            <a href="pengaturan.php" class="nav-item <?= $current_page === 'pengaturan.php' ? 'active' : '' ?>">
                <i class="fas fa-cogs"></i> <span>Pengaturan Toko</span>
            </a>

        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>

<style>
/* CSS Sidebar */
.sidebar { 
    width: 250px; 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
    min-height: 100vh; 
    position: fixed; 
    left: 0; 
    top: 0; 
    color: white; 
    overflow-y: auto; 
    box-shadow: 2px 0 5px rgba(0,0,0,0.1); 
    z-index: 1000; 
}

.sidebar-header { 
    padding: 25px 20px; 
    border-bottom: 1px solid rgba(255,255,255,0.1); 
}

.logo-section { 
    display: flex; 
    align-items: center; 
    gap: 12px; 
}

.logo-section i { 
    font-size: 1.8rem; 
}

.logo-section h3 { 
    font-size: 1.4rem; 
    font-weight: 800; 
    margin: 0; 
    letter-spacing: 1px;
}

.sidebar-nav { 
    padding: 20px 0; 
    flex-grow: 1; 
}

.nav-item { 
    display: flex; 
    align-items: center; 
    gap: 15px; 
    padding: 12px 25px; 
    color: rgba(255,255,255,0.85); 
    text-decoration: none; 
    transition: all 0.3s; 
    border-left: 4px solid transparent; 
    font-size: 0.95rem;
}

.nav-item:hover, .nav-item.active { 
    background: rgba(255,255,255,0.15); 
    color: #fff; 
    border-left-color: #fff; 
    font-weight: 600;
}

.nav-item i { 
    width: 25px; 
    text-align: center; 
    font-size: 1.1rem;
}

.sidebar-footer { 
    padding: 20px; 
    border-top: 1px solid rgba(255,255,255,0.1); 
    background: rgba(0,0,0,0.1);
}

.btn-logout { 
    display: block; 
    width: 100%; 
    padding: 12px; 
    background: rgba(255, 60, 60, 0.25); 
    color: white; 
    text-align: center; 
    text-decoration: none; 
    border-radius: 8px; 
    transition: 0.3s; 
    font-weight: bold;
    border: 1px solid rgba(255,255,255,0.1);
}

.btn-logout:hover { 
    background: rgba(255, 60, 60, 0.5); 
    transform: translateY(-2px);
}
</style>