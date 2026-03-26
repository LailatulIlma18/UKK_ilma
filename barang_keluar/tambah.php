<?php
require_once '../includes/session.php';
require_once '../includes/functions.php';
requireLogin();

$barang = getAllBarang();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = addBarangKeluar($_POST);
    
    if ($result === true) {
        header("Location: index.php?message=add_success");
        exit;
    } elseif ($result === "stok_kurang") {
        $errors[] = "Stok tidak mencukupi untuk jumlah yang diminta!";
    } else {
        $errors[] = "Gagal menyimpan data";
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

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

    .form-control, .form-select {
        border: 1px solid #d7f1ee;
        border-radius: 10px;
        padding: 10px 15px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #5bbfc4;
        box-shadow: 0 0 0 0.25rem rgba(91, 191, 196, 0.15);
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
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tambah Barang Keluar</h1>
    <a href="index.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <?php if ($errors) : ?>
            <div class="alert alert-danger shadow-sm border-0 rounded-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= implode('<br>', $errors) ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label">Pilih Barang</label>
                    <select name="id_barang" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php foreach ($barang as $b) : ?>
                            <?php 
                                $id_produk = $b['id_barang'] ?? $b['id'] ?? '';
                                $stok_tampil = $b['stok_barang'] ?? $b['stok'] ?? 0;
                            ?>
                            <option value="<?= $id_produk ?>">
                                <?= htmlspecialchars($b['nama_barang']) ?> (Stok saat ini: <?= $stok_tampil ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jumlah Keluar</label>
                    <div class="input-group">
                        <input type="number" name="jumlah" class="form-control" required min="1">
                        <span class="input-group-text bg-light"><i class="bi bi-box-arrow-right"></i></span>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Keterangan / Tujuan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Pengiriman ke Cabang Bekasi atau Penjualan Retail"></textarea>
            </div>

            <div class="d-grid d-md-block">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Barang Keluar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- <?php include '../includes/footer.php'; ?> -->