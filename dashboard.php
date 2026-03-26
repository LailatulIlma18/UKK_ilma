<?php
require_once 'includes/session.php';
require_once 'includes/functions.php';
requireLogin();

$successMessage = '';
if (isset($_SESSION['success_login'])) {
    $successMessage = $_SESSION['success_login'];
    unset($_SESSION['success_login']); 
}

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
$total_barang = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT SUM(stok_barang) as total FROM barang");
$total_stok = mysqli_fetch_assoc($result)['total'] ?? 0;

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang WHERE stok_barang < 10");
$stok_rendah = mysqli_fetch_assoc($result)['total'];

$today = date('Y-m-d');
$result = mysqli_query($conn, "
    SELECT 
        (SELECT COUNT(*) FROM barang_masuk WHERE DATE(tanggal_masuk) = '$today')
      + (SELECT COUNT(*) FROM barang_keluar WHERE DATE(tanggal_keluar) = '$today')
        AS total
");
$transaksi_hari_ini = mysqli_fetch_assoc($result)['total'];

mysqli_close($conn);

$barang_stok_rendah = getAllBarang();
$barang_stok_rendah = array_filter($barang_stok_rendah, function($item) {
    return $item['stok'] < 10;
});

$page_title = 'Dashboard';
include 'includes/header.php';
include 'includes/navbar.php'; 
?>

<style>
    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        margin-bottom: 20px;
    }

    .card-stat {
        border-radius: 16px;
        padding: 10px;
        color: #3b6f73;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .card-stat:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.12);
    }

    .card-stat h6 { font-weight: 500; opacity: 0.9; }
    .card-stat h2 { font-weight: 700; }
    .card-stat i { font-size: 2.5rem; opacity: 0.6; }

    .card-barang { background: linear-gradient(135deg, #b8f1ed, #e3faf8); }
    .card-stok { background: linear-gradient(135deg, #d6f5e3, #f0fff8); }
    .card-warning { background: linear-gradient(135deg, #fff0c1, #fff8e1); }
    .card-transaksi { background: linear-gradient(135deg, #f7c1d9, #fde6ef); }

    .badge-stok-warning {
        background-color: #ffc107;
        color: #5a4300;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
    }

    #welcomeModal .modal-content, #logoutModal .modal-content { border-radius: 16px; border: none; }
    #welcomeModal .modal-header, #logoutModal .modal-header {
        background: linear-gradient(135deg, #6fcfc3, #f2a7b8);
        color: #ffffff;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
    }
    #welcomeModal .btn-primary, #logoutModal .btn-confirm {
        background: linear-gradient(135deg, #5bbfc4, #f2a7b8);
        border: none;
        border-radius: 20px;
        padding: 8px 26px;
        color: #ffffff;
    }
    .btn-batal { border-radius: 20px; padding: 8px 26px; background: #f8f9fa; border: 1px solid #eee; }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card card-stat card-barang">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Barang</h6>
                        <h2 class="mb-0"><?php echo $total_barang; ?></h2>
                    </div>
                    <i class="bi bi-box"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card card-stat card-stok">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Stok</h6>
                        <h2 class="mb-0"><?php echo $total_stok; ?></h2>
                    </div>
                    <i class="bi bi-stack"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card card-stat card-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Stok Rendah</h6>
                        <h2 class="mb-0"><?php echo $stok_rendah; ?></h2>
                    </div>
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card card-stat card-transaksi">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Transaksi Hari Ini</h6>
                        <h2 class="mb-0"><?php echo $transaksi_hari_ini; ?></h2>
                    </div>
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-exclamation-triangle text-warning"></i> Barang dengan Stok Rendah
                </h5>
            </div>
            <div class="card-body">
                <?php if (count($barang_stok_rendah) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Varian</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($barang_stok_rendah as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['kode_barang']); ?></td>
                                <td><?php echo htmlspecialchars($item['nama_barang']); ?></td>
                                <td><?php echo htmlspecialchars($item['varian_barang']); ?></td>
                                <td><span class="badge badge-stok-warning"><?php echo $item['stok']; ?></span></td>
                                <td>
                                    <a href="barang/tambah.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-success mb-0">
                    <i class="bi bi-check-circle"></i> Tidak ada barang dengan stok rendah.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (!empty($successMessage)): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            title: 'Selamat Datang!',
            text: '<?php echo htmlspecialchars($successMessage); ?>',
            icon: 'success',
            background: '#ffffff',
            confirmButtonColor: '#3b6f73',
            confirmButtonText: 'Mulai',
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            },
            customClass: {
                popup: 'rounded-4 shadow-lg border-0'
            }
        });
    });
</script>
<?php endif; ?>

<?php 
echo '      </main>
        </div>
    </div>';
include 'includes/footer.php'; 
?>