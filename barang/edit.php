<?php
require_once '../includes/session.php';
require_once '../includes/functions.php';
requireLogin();

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$id = $_GET['id'] ?? 0;
$barang = getBarangById($id);

if (!$barang) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_barang = cleanInput($_POST['kode_barang']);
    $nama_barang = cleanInput($_POST['nama_barang']);
    $varian_barang = cleanInput($_POST['varian_barang']);
    $keterangan = cleanInput($_POST['keterangan']);
    $harga_satuan = (int)$_POST['harga_satuan'];
    
    $query = "UPDATE barang SET 
              kode_barang = ?, 
              nama_barang = ?, 
              varian_barang = ?, 
              keterangan = ?, 
              harga_satuan = ? 
              WHERE id_barang = ?";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ssssii', 
        $kode_barang, 
        $nama_barang, 
        $varian_barang, 
        $keterangan, 
        $harga_satuan, 
        $id
    );
    
    if (mysqli_stmt_execute($stmt)) {
        header('Location: index.php?message=update_success');
        exit();
    } else {
        $error = "Gagal mengupdate barang! Error: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}

$page_title = 'Edit Barang';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<style>
    h1.h2 {
     color: #3b6f73; 
     font-weight: 700; 
     letter-spacing: -0.5px; 
    }
    .card { 
        border: none; 
        border-radius: 20px; 
        box-shadow: 0 10px 30px rgba(59, 111, 115, 0.08);
     }
    .form-label { 
        color: #3b6f73; 
        font-weight: 600; font-size: 0.9rem;
        margin-bottom: 8px; 
        margin-left: 5px; 
    }
    .form-control { 
        border: 1.5px solid #e8f8f6; 
        border-radius: 12px; 
        padding: 12px 18px; 
        transition: all 0.2s ease; 
        background-color: #fdfdfd; 
    }
    .form-control:focus { 
        border-color: #5bbfc4; 
        box-shadow: 0 0 0 0.25rem rgba(91, 191, 196, 0.1); 
        background-color: #fff; 
    }
    .input-group-text { 
        background-color: #e8f8f6; 
        border: 1.5px solid #e8f8f6; 
        color: #3b6f73; 
        border-radius: 12px 0 0 12px; 
        font-weight: 700; 
    }
    .btn-primary { 
        background: linear-gradient(135deg, #5bbfc4, #3b6f73); 
        border: none; 
        border-radius: 12px; 
        padding: 12px 25px; 
        font-weight: 600; 
        transition: all 0.3s ease; 
    }
    .btn-primary:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 5px 15px rgba(59, 111, 115, 0.3); 
    }
    .btn-secondary { 
        background-color: #fff; 
        border: 1.5px solid #d7f1ee; 
        color: #3b6f73; 
        border-radius: 12px; 
        font-weight: 600; 
    }
    .info-badge { 
        background-color: #e8f8f6; 
        color: #3b6f73; 
        padding: 4px 10px; 
        border-radius: 8px; 
        font-size: 0.75rem; 
        font-weight: 700; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2"><i class="bi bi-pencil-square me-2"></i>Edit Barang</h1>
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger border-0 rounded-3 mb-4 d-flex align-items-center">
                            <i class="bi bi-exclamation-octagon-fill me-2 fs-5"></i>
                            <div><?php echo $error; ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <form id="formEditBarang" method="POST" action="">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="kode_barang" class="form-label">Kode Barang</label>
                                <input type="text" class="form-control" id="kode_barang" name="kode_barang" 
                                       value="<?php echo htmlspecialchars($barang['kode_barang']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nama_barang" class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" 
                                       value="<?php echo htmlspecialchars($barang['nama_barang']); ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="varian_barang" class="form-label">Varian</label>
                                <input type="text" class="form-control" id="varian_barang" name="varian_barang" 
                                       value="<?php echo htmlspecialchars($barang['varian_barang']); ?>" placeholder="Warna, ukuran, dll">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label d-flex justify-content-between">
                                    Stok Saat Ini
                                    <span class="info-badge fw-normal"><i class="bi bi-lock-fill"></i> System Locked</span>
                                </label>
                                <input type="number" class="form-control bg-light" value="<?php echo htmlspecialchars($barang['stok']?? '0'); ?>" readonly>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="harga_satuan" class="form-label">Harga Satuan</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="harga_satuan" name="harga_satuan" 
                                           value="<?php echo htmlspecialchars($barang['harga_satuan']); ?>" required min="0">
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?php echo htmlspecialchars($barang['keterangan'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <div class="mt-5 d-flex justify-content-end">
                            <button type="button" id="btnSubmit" class="btn btn-primary px-5 shadow-sm">
                                <i class="bi bi-save me-2"></i> Update Barang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('btnSubmit').addEventListener('click', function() {
        Swal.fire({
            title: 'Simpan Perubahan?',
            text: "Pastikan data barang yang diedit sudah benar.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3b6f73',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Update!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formEditBarang').submit();
            }
        });
    });
</script>

<?php include '../includes/footer.php'; ?>