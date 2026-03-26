<?php
require_once '../includes/session.php';
require_once '../includes/functions.php';
requireLogin();

$barang = getAllBarang();
$page_title = 'Data Barang';

include '../includes/header.php'; 
include '../includes/navbar.php'; 
?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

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
    }

    .dataTables_filter {
        margin-bottom: 20px;
    }

    .dataTables_filter .input-group {
        width: 350px;
        float: right;
    }

    .dataTables_filter input {
        border: 2px solid #d7f1ee !important;
        border-radius: 10px 0 0 10px !important;
        padding: 8px 15px !important;
        outline: none !important;
    }

    .dataTables_filter input:focus {
        border-color: #5bbfc4 !important;
        box-shadow: none !important;
    }

    #btnSearchClick {
        border-radius: 0 10px 10px 0 !important;
        background-color: #3b6f73 !important;
        border: none;
    }

    td[data-label="Nama"] strong {
    text-align: right;
    max-width: 70%; 
    word-break: break-word;
}

.btn-action {
    width: 32px !important;
    height: 32px !important;
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    padding: 0 !important;
    flex: none !important;
}

.btn-action i {
    font-size: 14px;
}

/* ---TAMPILAN HP */
@media (max-width: 767.98px) {
    td[data-label] {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 10px !important;
        text-align: right;
    }

    td[data-label]::before {
        content: attr(data-label);
        font-weight: bold;
        text-transform: uppercase;
        margin-right: auto;
        text-align: left;
    }

    td[data-label="Aksi"] .d-flex, 
    td[data-label="Aksi"] .btn-group {
        margin-left: auto;
    }
}

    .badge.bg-secondary {
        background-color: #e8f8f6 !important;
        color: #3b6f73 !important;
        border: 1px solid #d7f1ee;
    }

    .badge.bg-success { background-color: #5bbfc4 !important; }
    .badge.bg-warning { background-color: #ffc107 !important; }

    @media (max-width: 767.98px) {
        .dataTables_filter .input-group {
            width: 100% !important;
            float: none;
        }

        #tabelBarangSkintific thead {
            display: none;
        }

        #tabelBarangSkintific tbody tr {
            display: block;
            margin-bottom: 1rem;
            border: 1px solid #d7f1ee;
            border-radius: 12px;
            background: #fff;
            padding: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        #tabelBarangSkintific tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: right;
            border-bottom: 1px solid #f1f1f1;
            padding: 10px 5px !important;
        }

        #tabelBarangSkintific tbody td:last-child {
            border-bottom: none;
            justify-content: center;
            padding-top: 15px !important;
        }

        #tabelBarangSkintific tbody td::before {
            content: attr(data-label);
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.75rem;
            color: #3b6f73;
            text-align: left;
        }
        
        .btn-group {
            width: 100%;
        }
        .btn-group .btn {
            padding: 8px; 
        }
    }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Data Barang</h1>
    <a href="tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Restock Barang
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($barang)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data barang. 
                <a href="create.php" class="alert-link">Tambah barang pertama</a>
            </div>
        <?php else: ?>
            <div class="table-responsive border-0">
                <table id="tabelBarangSkintific" class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Varian</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($barang as $item): ?>
                        <tr>
                            <td data-label="No"><?php echo $no++; ?></td>
                            <td data-label="Kode">
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($item['kode_barang']); ?></span>
                            </td>
                            <td data-label="Nama">
                                <strong><?php echo htmlspecialchars($item['nama_barang']); ?></strong>
                            </td>                            
                            <td data-label="Varian"><?php echo htmlspecialchars($item['varian_barang']); ?></td>
                            <td data-label="Stok">
                                <?php if ($item['stok'] < 10): ?>
                                    <span class="badge bg-warning text-dark"><?php echo $item['stok']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?php echo $item['stok']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Harga"><?php echo formatRupiah($item['harga_satuan'] ?? 0); ?></td>

                           <td data-label="Aksi">
                            <div class="d-flex gap-1 justify-content-center"> 
                                <a href="edit.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-primary btn-action" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger btn-action delete-btn"
                                data-name="<?php echo htmlspecialchars($item['nama_barang']); ?>" title="Hapus">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    var table = $('#tabelBarangSkintific').DataTable({
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
        "language": {
            "search": "",
            "searchPlaceholder": "Cari nama/kode barang...",
            "lengthMenu": "Tampil _MENU_",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "paginate": { "next": "Next", "previous": "Prev" }
        }
    });

    $('.dataTables_filter label').contents().filter(function(){
        return this.nodeType === 3;
    }).remove(); 
    
    var searchInput = $('.dataTables_filter input').detach().removeClass('form-control-sm').addClass('form-control');
    $('.dataTables_filter').append('<div class="input-group" id="searchGroup"></div>');
    $('#searchGroup').append(searchInput);
    $('#searchGroup').append('<button class="btn btn-primary" type="button" id="btnSearchClick"><i class="bi bi-search"></i></button>');

    const toastAesthetic = (title, text, icon) => {
        Swal.fire({
            icon: icon,
            title: title,
            text: text,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
            background: '#ffffff',
            iconColor: icon === 'success' ? '#5bbfc4' : '#f27474',
            customClass: {
                popup: 'rounded-4 shadow-sm',
                title: 'fw-bold text-dark',
            }
        });
    };

    const urlParams = new URLSearchParams(window.location.search);
    const message = urlParams.get('message');

    if (message === 'update_success') {
        toastAesthetic('Berhasil Update!', 'Stock Barang Telah Diperbarui', 'success');
    } else if (message === 'delete_success') {
        toastAesthetic('Berhasil Dihapus!', 'Barang telah dihapus dari sistem.', 'success');
    } else if (message === 'add_success') {
        toastAesthetic('Berhasil Tambah!', 'Barang baru berhasil didaftarkan.', 'success');
    }

    if (message) {
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const name = $(this).data('name');
        const href = $(this).attr('href');
        
        Swal.fire({
            title: 'Hapus Barang?',
            html: `Yakin ingin menghapus <br><strong class="text-danger">${name}</strong>?`,
            icon: 'warning',
            iconColor: '#f8bb86',
            showCancelButton: true,
            confirmButtonColor: '#3b6f73',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            background: '#ffffff',
            customClass: {
                popup: 'rounded-4 shadow',
                confirmButton: 'px-4 py-2 rounded-3',
                cancelButton: 'px-4 py-2 rounded-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
               
                window.location.href = href;
            }
        });
    });
});
</script>

<style>
    .swal2-popup {
        font-family: 'Poppins', sans-serif !important;
        padding: 2rem !important;
    }
</style>

<?php include '../includes/footer.php'; ?>

