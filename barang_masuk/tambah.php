<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$barang = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");
$errors = [];

$queryKode = "SELECT kode_barang FROM barang ORDER BY id_barang DESC LIMIT 1";
$resultKode = mysqli_query($conn, $queryKode);
if (mysqli_num_rows($resultKode) > 0) {
    $row = mysqli_fetch_assoc($resultKode);
    $angka = (int) substr($row['kode_barang'], 3);
    $angka++;
    $kode_barang_otomatis = 'SKN' . str_pad($angka, 3, '0', STR_PAD_LEFT);
} else {
    $kode_barang_otomatis = 'SKN001';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    mysqli_begin_transaction($conn);

    try {
        if (isset($_POST['action']) && $_POST['action'] == 'new_item') {
            $kode = $_POST['kode_barang'];
            $nama = $_POST['nama_barang'];
            $varian = $_POST['varian_barang'] ?? '';
            $stok = (int)$_POST['stok_barang'];
            $ket = $_POST['keterangan'] ?? '';
            $harga = (int)$_POST['harga_satuan'];

            $q1 = "INSERT INTO barang (kode_barang, nama_barang, varian_barang, stok_barang, keterangan, harga_satuan) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt1 = mysqli_prepare($conn, $q1);
            mysqli_stmt_bind_param($stmt1, 'sssisi', $kode, $nama, $varian, $stok, $ket, $harga);
            mysqli_stmt_execute($stmt1);
            
            $id_baru = mysqli_insert_id($conn);

            $q2 = "INSERT INTO barang_masuk (id_barang, jumlah, keterangan, tanggal_masuk) VALUES (?, ?, ?, NOW())";
            $stmt2 = mysqli_prepare($conn, $q2);
            $ket_riwayat = "Stok awal barang baru";
            mysqli_stmt_bind_param($stmt2, 'iis', $id_baru, $stok, $ket_riwayat);
            mysqli_stmt_execute($stmt2);

        } else if (isset($_POST['id_barang'])) {
            $id_exist = (int)$_POST['id_barang'];
            $jml = (int)$_POST['jumlah'];
            $ket_m = $_POST['keterangan'] ?? '';

            mysqli_query($conn, "UPDATE barang SET stok_barang = stok_barang + $jml WHERE id_barang = $id_exist");
            
            $q3 = "INSERT INTO barang_masuk (id_barang, jumlah, keterangan, tanggal_masuk) VALUES (?, ?, ?, NOW())";
            $stmt3 = mysqli_prepare($conn, $q3);
            mysqli_stmt_bind_param($stmt3, 'iis', $id_exist, $jml, $ket_m);
            mysqli_stmt_execute($stmt3);
        }

            mysqli_commit($conn);
            header("Location: ../barang/index.php?message=add_success");
            exit();

        } catch (Exception $e) {
            mysqli_rollback($conn);
            header("Location: ../barang/index.php?message=delete_error"); 
            exit();
        }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>


<style>
    <style>
    h1.h2 {
        color: #3b6f73;
        font-weight: 700;
    }
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .form-label {
        color: #3b6f73;
        font-weight: 600;
        margin-bottom: 8px;
    }

    /* 3. Input Fields */
    .form-control {
        border: 1px solid #d7f1ee;
        border-radius: 10px;
        padding: 10px 15px;
    }

    .form-control:focus {
        border-color: #5bbfc4;
        box-shadow: 0 0 0 0.25 row rgba(91, 191, 196, 0.25);
    }

    .form-control[readonly] {
        background-color: #f8fcfc;
        border-color: #d7f1ee;
        color: #5bbfc4;
        font-weight: bold;
    }

    .input-group-text {
        background-color: #e8f8f6;
        border: 1px solid #d7f1ee;
        color: #3b6f73;
        border-radius: 10px 0 0 10px;
        font-weight: bold;
    }

    .btn-primary {
        background: linear-gradient(135deg, #5bbfc4, #3b6f73);
        border: none;
        border-radius: 10px;
        padding: 10px 25px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(59, 111, 115, 0.2);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #3b6f73, #2a5053);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(59, 111, 115, 0.3);
    }

    .btn-secondary {
        background-color: #ffffff;
        border: 1px solid #d7f1ee;
        color: #3b6f73;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background-color: #f8fcfc;
        color: #3b6f73;
        border-color: #5bbfc4;
    }

    .bi-plus-circle, .bi-save, .bi-arrow-left {
        margin-right: 5px;
    }
</style>
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tambah Barang Baru</h1>
    <a href="index.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="action" value="new_item">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="kode_barang" class="form-label">Kode Barang</label>
                    <input type="text" class="form-control" id="kode_barang" name="kode_barang" value="<?= $kode_barang_otomatis; ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="varian_barang" class="form-label">Varian</label>
                    <input type="text" class="form-control" id="varian_barang" name="varian_barang">
                </div>
                <div class="col-md-6">
                    <label for="stok_barang" class="form-label">Stok Awal</label>
                    <input type="number" class="form-control" id="stok_barang" name="stok_barang" required min="0">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="2"></textarea>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="harga_satuan" class="form-label">Harga Satuan (Harga Beli)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" id="harga_satuan" name="harga_satuan" 
                               required min="0" onchange="calculateHargaJual()">
                    </div>
                </div>
             
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Barang
            </button>
        </form>
    </div>
</div>

<!-- <script>
function calculateHargaJual() {
    const hargaSatuan = document.getElementById('harga_satuan').value;
    if (hargaSatuan) {
        const markup = 5; // 5%
        const hargaJual = Math.round(parseInt(hargaSatuan) * (1 + (markup/100)));
        document.getElementById('harga_jual_preview').value = hargaJual.toLocaleString('id-ID');
        document.getElementById('harga_jual').value = hargaJual;
    }
}

// Hitung otomatis saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    calculateHargaJual();
});
</script> -->

<?php include '../includes/footer.php'; ?>