<?php
date_default_timezone_set('Asia/Jakarta');
require_once '../includes/session.php';
require_once '../includes/functions.php';
requireLogin();

$data = getAllBarangKeluar(); 
$page_title = 'Barang Keluar';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    h1.h2{
        color: #3b6f73; 
        font-weight: 700; 
    }
    .btn-primary{ 
        background: linear-gradient(135deg, #5bbfc4, #3b6f73); 
        border: none; 
    }
    .card{
        border: none; border-radius: 15px; 
        box-shadow: 0 5px 20px rgba(0,0,0,0.05); 
        overflow: hidden;
    }
    .table thead th{ 
        color: #3b6f73; 
        text-transform: uppercase; 
        font-size: 0.85rem;
    }
    .badge.bg-danger{
         background-color: #f8d7da !important; 
         color: #dc3545 !important; 
         border: 1px solid #f5c2c7;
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

\        .table, .table tbody, .table tr, .table td {
            display: block !important;
            width: 100% !important;
        }

        .table tbody tr {
            margin-bottom: 1.5rem;
            border: 1px solid #d7f1ee !important;
            border-radius: 15px;
            padding: 12px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .table tbody td {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            text-align: right !important;
            padding: 10px 5px !important;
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
            text-align: left;
        }
        
        .table tbody td strong, 
        .table tbody td span {
            margin-left: auto;
        }
    }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Data Barang Keluar</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-dash-circle"></i> Catat Barang Keluar
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($data)) : ?>
            <div class="alert alert-info border-0 shadow-sm" style="background-color: #e8f8f6; color: #3b6f73;">
                <i class="bi bi-info-circle"></i> Belum ada data barang keluar.
            </div>
        <?php else : ?>
            <div class="table-responsive border-0">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Jumlah </th>
                            <th> Total Harga</th>
                            <th>Keterangan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($data as $row) : ?>
                        <tr>
                            <td data-label="No"><?= $no++ ?></td>
                            <td data-label="Nama "><strong><?= htmlspecialchars($row['nama_barang']); ?></strong></td>
                            <td data-label="Harga">Rp <?= number_format($row['harga_satuan'] ?? 0, 0, ',', '.'); ?></td> 
                            <td data-label="Jumlah">
                              <span class="badge bg-danger">- <?= $row['jumlah'] ?></span>
                            </td>
                            <td data-label="Total Harga">
                              <strong>Rp <?= number_format(($row['harga_satuan'] ?? 0) * $row['jumlah'], 0, ',', '.'); ?></strong>
                            </td>                      
                            <td data-label="Keterangan">
                               <span class="badge bg-secondary"><?= htmlspecialchars($row['keterangan'] ?: '-'); ?></span>
                            </td>
                             <td data-label="Tanggal"><?= date('d/m/Y', strtotime($row['tanggal_keluar'])); ?></td>
                         </tr>
                         <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('message')) {
        const message = urlParams.get('message');
        
        // Konfigurasi Toast yang lebih modern
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            // Efek pop-up animasi masuk dari samping
            showClass: {
                popup: 'animate__animated animate__fadeInRight animate__faster'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutRight animate__faster'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        if (message === 'add_success') {
            Toast.fire({
                icon: 'success',
                title: '<span style="color: #3b6f73; font-weight: 700;">Berhasil Tersimpan!</span>',
                text: 'Data barang keluar telah dicatat ke sistem.',
                background: '#ffffff',
                iconColor: '#5bbfc4',
                customClass: {
                    popup: 'rounded-4 shadow-lg border-start border-4 border-info', // Tambahan border samping
                }
            });
        } else if (message === 'delete_success') {
             Toast.fire({
                icon: 'success',
                title: '<span style="color: #3b6f73; font-weight: 700;">Terhapus!</span>',
                text: 'Riwayat data telah berhasil dibersihkan.',
                background: '#ffffff',
                iconColor: '#3b6f73',
                customClass: {
                    popup: 'rounded-4 shadow-lg border-start border-4 border-info',
                }
            });
        }
        
        // Membersihkan URL agar rapi
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});
</script>

<?php include '../includes/footer.php'; ?>