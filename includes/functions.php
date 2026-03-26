<?php
require_once __DIR__ . '/../config/database.php';

if (!function_exists('getConnection')) {
    function getConnection() {
        return mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    }
}

// ========== FUNGSI BARANG ==========

function getAllBarang() {
    $conn = getConnection();
    $query = "SELECT id_barang as id, kode_barang, nama_barang, varian_barang, 
                     stok_barang as stok, keterangan, harga_satuan
              FROM barang ORDER BY id_barang DESC";
    $result = mysqli_query($conn, $query);
    
    $barang = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $barang[] = $row;
    }
    
    mysqli_close($conn);
    return $barang;
}

function getBarangById($id) {
    $conn = getConnection();
    $id = mysqli_real_escape_string($conn, $id);
    $query = "SELECT id_barang as id, kode_barang, nama_barang, varian_barang, 
                     stok_barang as stok, keterangan, harga_satuan 
              FROM barang WHERE id_barang = '$id'";
    $result = mysqli_query($conn, $query);
    $barang = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return $barang;
}

function addBarang($data) {
    $conn = getConnection();
    
    $kode_barang = mysqli_real_escape_string($conn, $data['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $data['nama_barang']);
    $varian_barang = mysqli_real_escape_string($conn, $data['varian_barang'] ?? '');
    $stok_barang = intval($data['stok'] ?? 0);
    $keterangan = mysqli_real_escape_string($conn, $data['keterangan'] ?? '');
    $harga_satuan = intval($data['harga_satuan'] ?? 0);

    // Query diperbaiki dengan menyertakan harga_satuan
    $query = "INSERT INTO barang (kode_barang, nama_barang, varian_barang, stok_barang, keterangan, harga_satuan) 
              VALUES ('$kode_barang', '$nama_barang', '$varian_barang', $stok_barang, '$keterangan', $harga_satuan)";
    
    $result = mysqli_query($conn, $query);
    $success = $result ? mysqli_insert_id($conn) : false;
    mysqli_close($conn);
    
    return $success;
}

function updateBarang($id, $data) {
    $conn = getConnection();
    
    $id = mysqli_real_escape_string($conn, $id);
    $nama_barang = mysqli_real_escape_string($conn, $data['nama_barang']);
    $varian_barang = mysqli_real_escape_string($conn, $data['varian_barang'] ?? '');
    $keterangan = mysqli_real_escape_string($conn, $data['keterangan'] ?? '');
    $harga_satuan = intval($data['harga_satuan'] ?? 0);
    
    // Perbaikan: Menghapus koma sebelum WHERE agar tidak error
    $query = "UPDATE barang SET 
              nama_barang = '$nama_barang',
              varian_barang = '$varian_barang',
              keterangan = '$keterangan',
              harga_satuan = $harga_satuan
              WHERE id_barang = '$id'";
    
    $result = mysqli_query($conn, $query);
    mysqli_close($conn);
    
    return $result;
}

function deleteBarang($id) {
    $conn = getConnection();
    $id = mysqli_real_escape_string($conn, $id);

    $query = "DELETE FROM barang WHERE id_barang = '$id'";
    $result = mysqli_query($conn, $query);
    mysqli_close($conn);

    return $result;
}

// ========== FUNGSI BARANG MASUK ==========

function getAllBarangMasuk() {
    $conn = getConnection();
    $query = "SELECT bm.*, b.nama_barang
              FROM barang_masuk bm
              JOIN barang b ON bm.id_barang = b.id_barang
              ORDER BY bm.tanggal_masuk DESC, bm.id_barang_masuk DESC";

    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    mysqli_close($conn);
    return $data;
}

function addBarangMasuk($data) {
    $conn = getConnection();

    $id_barang  = (int)$data['id_barang']; 
    $jumlah     = (int)$data['jumlah'];
    $keterangan = mysqli_real_escape_string($conn, $data['keterangan']);

    mysqli_begin_transaction($conn);
    try {
        $query = "INSERT INTO barang_masuk (id_barang, jumlah, keterangan, tanggal_masuk) 
                  VALUES ($id_barang, $jumlah, '$keterangan', NOW())";
        mysqli_query($conn, $query);

        $updateStok = "UPDATE barang SET stok_barang = stok_barang + $jumlah WHERE id_barang = $id_barang";
        mysqli_query($conn, $updateStok);

        mysqli_commit($conn);
        return true;
    } catch (Exception $e) {
        mysqli_rollback($conn);
        return false;
    }
}

// ========== FUNGSI BARANG KELUAR ==========

function getAllBarangKeluar() {
    $conn = getConnection();
    $query = "SELECT bk.*, b.nama_barang, b.harga_satuan 
              FROM barang_keluar bk 
              JOIN barang b ON bk.id_barang = b.id_barang 
              ORDER BY bk.tanggal_keluar DESC, bk.id_barang_keluar DESC";
              
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_close($conn);
    return $rows;
}

function addBarangKeluar($data) {
    $conn = getConnection();

    $id_barang  = (int)$data['id_barang']; 
    $jumlah     = (int)$data['jumlah'];
    $harga_satuan = (int)($data['harga_satuan'] ?? 0);
    $keterangan = mysqli_real_escape_string($conn, $data['keterangan']);

    $cek_stok = mysqli_query($conn, "SELECT stok_barang FROM barang WHERE id_barang = $id_barang");
    $row = mysqli_fetch_assoc($cek_stok);

    if ($row['stok_barang'] < $jumlah) {
        return "stok_kurang";
    }

    mysqli_begin_transaction($conn);
    try {
        $query = "INSERT INTO barang_keluar (id_barang, jumlah, harga_satuan, keterangan, tanggal_keluar) 
                  VALUES ($id_barang, $jumlah, $harga_satuan, '$keterangan', NOW())";
        mysqli_query($conn, $query);

        mysqli_query($conn, "UPDATE barang SET stok_barang = stok_barang - $jumlah WHERE id_barang = $id_barang");

        mysqli_commit($conn);
        return true;
    } catch (Exception $e) {
        mysqli_rollback($conn);
        return false;
    }
}


function verifyLogin($nama_user, $password) {
    $conn = getConnection();
    $nama_user = mysqli_real_escape_string($conn, $nama_user);
    
    $query = "SELECT * FROM user WHERE nama_user = '$nama_user'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (md5($password) === $user['password']) {
            mysqli_close($conn);
            return [
                'id' => $user['id_user'],
                'nama_user' => $user['nama_user'],
                'nama_lengkap' => $user['nama_user'],
                'role' => 'admin'
            ];
        }
    }
    mysqli_close($conn);
    return false;
}

function formatRupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function getBarangStatistik() {
    $conn = getConnection();
    $query = "SELECT 
                COUNT(*) as total_barang,
                SUM(stok_barang) as total_stok,
                SUM(harga_satuan * stok_barang) as nilai_persediaan
              FROM barang";
    
    $result = mysqli_query($conn, $query);
    $statistik = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return $statistik;
}
?>