<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

function isActive($page, $dir = '') {
    global $current_page, $current_dir;
    if ($dir === '') {
        return $current_page == $page ? 'active' : '';
    }
    return ($current_page == 'index.php' && $current_dir == $dir) ? 'active' : '';
}

$prefix = ($current_dir == 'barang' || $current_dir == 'barang_masuk' || $current_dir == 'barang_keluar' || $current_dir == 'laporan') ? '../' : '';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --nav-bg: #3b6f73;
        --sidebar-bg: #f8fcfc;
        --accent-color: #5bbfc4;
        --nav-height: 56px;
    }

    .navbar {
        background-color: var(--nav-bg);
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        z-index: 1060;
        height: var(--nav-height);
        padding: 0 1rem;
    }
    
    .navbar-brand { font-weight: bold; color: #ffffff !important; }

    .sidebar {
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        z-index: 1050;
        padding-top: var(--nav-height); 
        box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
        background-color: var(--sidebar-bg);
        transition: all 0.3s ease-in-out;
        display: flex;
        flex-direction: column;
    }

    .sidebar-menu-wrapper {
        flex: 1;
        overflow-y: auto;
    }

    .sidebar .nav-link {
        color: #3b6f73;
        padding: 10px 15px;
        border-radius: 8px;
        margin: 4px 12px;
        font-weight: 500;
        display: flex;
        align-items: center;
        transition: 0.2s;
        text-decoration: none;
    }

    .sidebar .nav-link i { 
        margin-right: 10px; 
        font-size: 1.1rem; 
        color: var(--accent-color); 
    }
    
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background: linear-gradient(135deg, #6fcfc3, #f2a7b8);
        color: #fff !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    }

    .sidebar .nav-link.active i, 
    .sidebar .nav-link:hover i { color: #fff; }

    /* Footer Sidebar Estetik */
    .sidebar-footer {
        padding: 15px;
        border-top: 1px solid rgba(0,0,0,0.05);
        background-color: #fff;
        margin: 10px;
        border-radius: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .user-info {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        color: #3b6f73;
        font-weight: 600;
    }

    .btn-logout-direct {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 8px;
        background-color: #fff5f5;
        color: #dc3545;
        border: 1px solid #feb2b2;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        transition: 0.3s;
        cursor: pointer;
    }

    .btn-logout-direct:hover {
        background-color: #dc3545;
        color: #fff;
    }

    @media (max-width: 767.98px) {
        .sidebar {
            top: var(--nav-height);
            left: -100%; 
            width: 100%;
            height: calc(100vh - var(--nav-height));
            visibility: hidden;
            display: flex !important;
        }
        .sidebar.show { left: 0; visibility: visible; }
    }

    @media (min-width: 768px) { .main-content { margin-left: 25%; padding-top: 20px; } }
    @media (min-width: 992px) { .main-content { margin-left: 16.666667%; } }
</style>

<nav class="navbar navbar-expand-md navbar-dark sticky-top">
    <div class="container-fluid">
        <button class="navbar-toggler border-0" type="button" id="btnToggleSidebar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand ms-2" href="<?= $prefix ?>dashboard.php">
            <i class="bi bi-database-add"></i> GlowStock
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar">
            <div class="sidebar-menu-wrapper">
                <ul class="nav flex-column mt-2">
                    <li class="nav-item">
                        <a class="nav-link <?= isActive('dashboard.php') ?>" href="<?= $prefix ?>dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActive('index.php', 'barang') ?>" href="<?= $prefix ?>barang/index.php">
                            <i class="bi bi-box"></i> Data Barang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActive('index.php', 'barang_masuk') ?>" href="<?= $prefix ?>barang_masuk/index.php">
                            <i class="bi bi-cart-plus"></i> Barang Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActive('index.php', 'barang_keluar') ?>" href="<?= $prefix ?>barang_keluar/index.php">
                            <i class="bi bi-cart-dash"></i> Barang Keluar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActive('index.php', 'laporan') ?>" href="<?= $prefix ?>laporan/index.php">
                            <i class="bi bi-bar-chart"></i> Laporan
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-footer">
                <div class="user-info">
                    <i class="bi bi-person-circle fs-4 me-2"></i>
                    <span><?= $_SESSION['nama_user'] ?? 'admin'; ?></span>
                </div>
                <a class="btn-logout-direct" id="btnLogoutAction">
                    <i class="bi bi-box-arrow-right me-2"></i> Keluar Sistem
                </a>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Fungsi Toggle Sidebar
    const btnToggle = document.getElementById('btnToggleSidebar');
    const sidebar = document.getElementById('sidebarMenu');
    
    if(btnToggle && sidebar) {
        btnToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('show');
        });
        document.addEventListener('click', function(e) {
            if (!sidebar.contains(e.target) && !btnToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }

    // 2. SweetAlert Logout Aesthetic
    const btnLogout = document.getElementById('btnLogoutAction');
    if(btnLogout) {
        btnLogout.addEventListener('click', function() {
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Apakah Anda yakin ingin keluar dari GlowStock?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3b6f73',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Logout!',
                cancelButtonText: 'Batal',
                background: '#f8fcfc',
                customClass: {
                    popup: 'rounded-4 shadow',
                    confirmButton: 'rounded-3 px-4',
                    cancelButton: 'rounded-3 px-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Animasi sukses singkat
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Sesi berakhir, mengalihkan...',
                        icon: 'success',
                        timer: 1200,
                        showConfirmButton: false
                    });
                    
                    // Arahkan ke auth/logout.php
                    setTimeout(function() {
                        window.location.href = "<?= $prefix ?>auth/logout.php";
                    }, 1200);
                }
            });
        });
    }
});
</script>