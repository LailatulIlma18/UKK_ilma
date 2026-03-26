<?php
date_default_timezone_set('Asia/Jakarta');
require_once '../includes/session.php';
require_once '../includes/functions.php';
requireLogin();

$data = getAllBarangMasuk();
$page_title = 'Barang Masuk';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<style>
    h1.h2 {
        color: #3b6f73;
        font-weight: 700;
    }

    .btn-primary {
        background: linear-gradient(135deg, #5bbfc4, #3b6f73);
        border: none;
        box-shadow: 0 4px 10px rgba(59, 111, 115, 0.2);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #3b6f73, #2a5053);
        transform: translateY(-1px);
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .table thead.table-light {
        background-color: #f8fcfc;
    }

    .table thead th {
        color: #3b6f73;
        border-bottom: 2px solid #d7f1ee;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        padding: 15px;
    }

    .table tbody tr:hover {
        background-color: #f2fafa;
    }

    .badge.bg-secondary {
        background-color: #e8f8f6 !important;
        color: #3b6f73 !important;
        border: 1px solid #d7f1ee;
    }

    .badge.bg-success {
        background-color: #5bbfc4 !important;
    }

   @media (max-width: 767.98px) {
    .d-flex.justify-content-between {
        flex-direction: column !important;
        align-items: flex-start !important;
    }

    .btn-toolbar {
        width: 100%;
        margin-top: 15px;
    }

    .btn-primary {
        width: 100%;
    }

    .table thead {
        display: none; 
    }

    .table, .table tbody, .table tr, .table td {
        display: block !important;
        width: 100% !important;
    }

    .table tbody tr {
        margin-bottom: 1.5rem;
        border: 1px solid #d7f1ee !important;
        border-radius: 15px;
        padding: 10px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .table tbody td {
        display: flex !important; 
        justify-content: space-between !important;
        align-items: center !important;
        text-align: right !important;
        padding: 10px 12px !important; 
        position: relative;
        border: none !important;
        border-bottom: 1px solid #f2fafa !important;
    }

    .table tbody td:last-child {
        border-bottom: none !important;
    }

    .table tbody td::before {
        content: attr(data-label);
        font-weight: 700;
        color: #3b6f73;
        text-transform: uppercase;
        font-size: 0.75rem;
        margin-right: 15px;
        text-align: left;
    }

    td[data-label="Aksi"] .d-flex, 
    td[data-label="Aksi"] .btn-group {
        margin-left: auto !important;
    }

    .table tbody td strong, 
    .table tbody td span {
        margin-left: auto;
    }
}
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Data Barang Masuk</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Barang Masuk
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($data)) : ?>
            <div class="alert alert-info border-0 shadow-sm" style="background-color: #e8f8f6; color: #3b6f73;">
                <i class="bi bi-info-circle"></i> Belum ada data barang masuk.
            </div>
        <?php else : ?>
            <div class="table-responsive border-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama </th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($data as $row) : ?>
                        <tr>
                            <td data-label="No"><?= $no++ ?></td>
                            <td data-label="Nama "><strong><?php echo htmlspecialchars($row['nama_barang']); ?></strong></td>
                            <td data-label="Jumlah">
                                <span class="badge bg-success"><?= $row['jumlah'] ?></span>
                            </td>
                            <td data-label="Keterangan">
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($row['keterangan'] ?: '-'); ?></span>
                            </td>
                            <td data-label="Tanggal"><?php echo date('d/m/Y', strtotime($row['tanggal_masuk'])); ?></td>
                            <td data-label="Aksi" class="text-center">
                                <div class="d-flex gap-1 justify-content-center"> 
                                    <a href="detail.php?id=<?= $row['id_barang_masuk']; ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="hapus.php?id=<?= $row['id_barang_masuk']; ?>"
                                       class="btn btn-sm btn-outline-danger delete-btn"
                                       data-name="<?= htmlspecialchars($row['nama_barang']); ?>" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Konfigurasi Global Toast (Notifikasi Pojok)
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        background: '#ffffff',
        color: '#3b6f73',
        iconColor: '#5bbfc4',
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    // 2. Alert Konfirmasi Hapus yang Elegan
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const name = this.getAttribute('data-name');
            const deleteUrl = this.getAttribute('href');
            
            Swal.fire({
                title: 'Hapus Riwayat?',
                html: `Apakah Anda yakin ingin menghapus data <br><b style="color: #d33;">${name}</b>?<br><small class="text-muted">Tindakan ini akan mengembalikan stok barang.</small>`,
                icon: 'warning',
                iconColor: '#f8bb86',
                showCancelButton: true,
                confirmButtonColor: '#3b6f73', 
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Data',
                cancelButtonText: 'Batalkan',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'rounded-4 shadow-lg border-0',
                    title: 'fw-bold',
                    confirmButton: 'px-4 py-2 rounded-3',
                    cancelButton: 'px-4 py-2 rounded-3'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeInUp animate__faster'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutDown animate__faster'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    });

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('message')) {
        const message = urlParams.get('message');

        if (message === 'delete_success') {
            Toast.fire({
                icon: 'success',
                title: 'Data berhasil dihapus',
                text: 'Stok barang telah diperbarui.'
            });
        } else if (message === 'add_success') {
            Toast.fire({
                icon: 'success',
                title: 'Berhasil disimpan',
                text: 'Data barang masuk telah dicatat.'
            });
        } else if (message === 'delete_error' || message === 'add_error') {
            Toast.fire({
                icon: 'error',
                title: 'Terjadi kesalahan',
                text: 'Gagal memproses data.'
            });
        }
        
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});
</script>

<?php include '../includes/footer.php'; ?>