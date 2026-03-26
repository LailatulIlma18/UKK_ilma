<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$barang_list = mysqli_query($conn, "SELECT id_barang, kode_barang, nama_barang, stok_barang FROM barang ORDER BY nama_barang ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'existing_item') {
    mysqli_begin_transaction($conn);
    try {
        $id_exist = (int)$_POST['id_barang'];
        $jml = (int)$_POST['jumlah'];
        $ket_m = $_POST['keterangan'] ?? '';

        mysqli_query($conn, "UPDATE barang SET stok_barang = stok_barang + $jml WHERE id_barang = $id_exist");
        
        $q3 = "INSERT INTO barang_masuk (id_barang, jumlah, keterangan, tanggal_masuk) VALUES (?, ?, ?, NOW())";
        $stmt3 = mysqli_prepare($conn, $q3);
        mysqli_stmt_bind_param($stmt3, 'iis', $id_exist, $jml, $ket_m);
        mysqli_stmt_execute($stmt3);

        mysqli_commit($conn);
        header("Location: index.php?message=add_success");
        exit();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        header("Location: index.php?message=add_error"); 
        exit();
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<style>
    h1.h2 { 
        color: #3b6f73; font-weight: 700;
     }
    .card {
        border: none;
        border-radius: 15px; 
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
     }
    .nav-pills .nav-link {
        color: #3b6f73; 
        font-weight: 600; 
        margin-bottom: 20px; 
        border: 1px solid #d7f1ee; 
        margin-right: 5px; 
    }
    .nav-pills .nav-link.active { 
        background: linear-gradient(135deg, #5bbfc4, #3b6f73); 
        color: white; 
        border: none; 
    }
    .form-label { 
        color: #3b6f73; 
        font-weight: 600; 
    }
    .btn-primary { 
        background: linear-gradient(135deg, #5bbfc4, #3b6f73); 
        border: none; 
        border-radius: 10px; 
        font-weight: 600; 
        transition: all 0.3s; 
    }
    .btn-primary:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 5px 15px rgba(59, 111, 115, 0.3);
 }
</style>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Restock Barang</h1>
    <a href="index.php" class="btn btn-outline-secondary rounded-pill"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <ul class="nav nav-pills nav-fill mb-4">
            <li class="nav-item">
                <a class="nav-link active" href="tambah.php"><i class="bi bi-box-seam"></i> Restock (Barang Lama)</a>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link" href="tambah_baru.php"><i class="bi bi-plus-circle"></i> Barang Baru</a>
            </li> -->
        </ul>

        <div class="card p-4">
            <form method="POST">
                <input type="hidden" name="action" value="existing_item">
                <div class="mb-3">
                    <label class="form-label">Pilih Barang</label>
                    <select name="id_barang" class="form-select select2" required>
                        <option value="">-- Cari Nama atau Kode Barang --</option>
                        <?php while($row_b = mysqli_fetch_assoc($barang_list)): ?>
                            <option value="<?= $row_b['id_barang']; ?>">
                                <?= $row_b['kode_barang']; ?> - <?= $row_b['nama_barang']; ?> (Stok: <?= $row_b['stok_barang']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah Masuk</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah stok tambahan" required min="1">
                </div>
                <div class="mb-4">
                    <label class="form-label">Keterangan (Opsional)</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Pengiriman dari Supplier A"></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-save"></i> Update Stok Barang
                </button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>