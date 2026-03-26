<?php
require_once '../includes/session.php';
require_once '../includes/functions.php';
requireLogin();

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Ambil filter tanggal jika ada
$tgl_mulai = $_GET['tgl_mulai'] ?? date('Y-m-01');
$tgl_selesai = $_GET['tgl_selesai'] ?? date('Y-m-d');

// Query Barang Masuk
$query_masuk = "SELECT bm.*, b.nama_barang, b.kode_barang 
                FROM barang_masuk bm 
                JOIN barang b ON bm.id_barang = b.id_barang 
                WHERE bm.tanggal_masuk BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'
                ORDER BY bm.tanggal_masuk DESC";
$res_masuk = mysqli_query($conn, $query_masuk);

// Query Barang Keluar
$query_keluar = "SELECT bk.*, b.nama_barang, b.kode_barang 
                 FROM barang_keluar bk 
                 JOIN barang b ON bk.id_barang = b.id_barang 
                 WHERE bk.tanggal_keluar BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'
                 ORDER BY bk.tanggal_keluar DESC";
$res_keluar = mysqli_query($conn, $query_keluar);

$page_title = "Laporan Inventaris";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<style>
    /* 1. Judul dan Tipografi */
    h1.h2 {
        color: #3b6f73;
        font-weight: 700;
    }

    /* 2. Tombol & Filter Styling */
    .btn-primary {
        background: linear-gradient(135deg, #5bbfc4, #3b6f73);
        border: none;
        box-shadow: 0 4px 10px rgba(59, 111, 115, 0.2);
    }

    .btn-danger {
        background: linear-gradient(135deg, #ff6b6b, #ee5253);
        border: none;
    }

    /* 3. Card & Table Styling */
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .table thead th {
        color: #3b6f73;
        background-color: #f8fcfc;
        border-bottom: 2px solid #d7f1ee;
        text-transform: uppercase;
        font-size: 0.8rem;
    }

    /* 4. Badge Status */
    .badge.bg-success { background-color: #5bbfc4 !important; }
    .badge.bg-danger { background-color: #ff6b6b !important; }

    /* 5. Print Optimization */
    @media print {
        .no-print, .navbar, .sidebar, footer { display: none !important; }
        
        /* Paksa warna muncul di PDF */
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        
        @page { size: auto; margin: 10mm; }
        
        .card { box-shadow: none !important; border: 1px solid #eee !important; }
        .col-lg-6 { width: 50% !important; float: left !important; }
        .container-fluid { width: 100% !important; padding: 0 !important; }
        body { background-color: white !important; }
    }
</style>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<div class="d-none d-print-block text-center mb-5 mt-4">
    <h1 class="display-2 fw-bold" style="color: #3b6f73; letter-spacing: 8px; font-family: 'serif';">SKINTIFIC</h1>
    <p class="text-muted"> Glowstock Report | Periode: <?= date('d/m/Y', strtotime($tgl_mulai)) ?> - <?= date('d/m/Y', strtotime($tgl_selesai)) ?></p>
    <hr style="border-top: 3px solid #3b6f73; opacity: 1;">
</div>

<div class="container-fluid pt-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h1 class="h2">Laporan Barang Masuk & Keluar</h1>
        <button onclick="window.print()" class="btn btn-danger px-4">
            <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
        </button>
    </div>

    <div class="card mb-4 no-print">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="color: #3b6f73;">Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="<?= $tgl_mulai ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="color: #3b6f73;">Tanggal Selesai</label>
                    <input type="date" name="tgl_selesai" class="form-control" value="<?= $tgl_selesai ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-filter"></i> Filter Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header bg-success text-white py-3" style="background: linear-gradient(135deg, #5bbfc4, #3b6f73) !important;">
                    <h6 class="mb-0"><i class="bi bi-box-arrow-in-down"></i> Riwayat Barang Masuk</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Tanggal</th>
                                <th>Barang</th>
                                <th class="text-center">Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($res_masuk)): ?>
                            <tr>
                                <td class="ps-3"><?= date('d/m/y', strtotime($row['tanggal_masuk'])) ?></td>
                                <td><strong><?= htmlspecialchars($row['nama_barang']) ?></strong></td>
                                <td class="text-center"><span class="badge bg-success">+<?= $row['jumlah'] ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header bg-danger text-white py-3">
                    <h6 class="mb-0"><i class="bi bi-box-arrow-up"></i> Riwayat Barang Keluar</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Tanggal</th>
                                <th>Barang</th>
                                <th class="text-center">Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($res_keluar)): ?>
                            <tr>
                                <td class="ps-3"><?= date('d/m/y', strtotime($row['tanggal_keluar'])) ?></td>
                                <td><strong><?= htmlspecialchars($row['nama_barang']) ?></strong></td>
                                <td class="text-center"><span class="badge bg-danger">-<?= $row['jumlah'] ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <?php include '../includes/footer.php'; ?> -->