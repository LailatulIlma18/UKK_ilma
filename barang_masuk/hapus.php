<?php
require_once '../includes/session.php';
require_once '../includes/functions.php';
requireLogin();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id_masuk = $_GET['id'];
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$query_data = "SELECT id_barang, jumlah FROM barang_masuk WHERE id_barang_masuk = '$id_masuk'";
$result_data = mysqli_query($conn, $query_data);
$data = mysqli_fetch_assoc($result_data);

if ($data) {
    $id_barang = $data['id_barang'];
    $jumlah = $data['jumlah'];

    mysqli_begin_transaction($conn);

    try {
        $query_del = "DELETE FROM barang_masuk WHERE id_barang_masuk = '$id_masuk'";
        mysqli_query($conn, $query_del);

        $query_stok = "UPDATE barang SET stok_barang = stok_barang - $jumlah WHERE id_barang = '$id_barang'";
        mysqli_query($conn, $query_stok);

        mysqli_commit($conn);
        header('Location: index.php?message=delete_success');
    } catch (Exception $e) {
        mysqli_rollback($conn);
        header('Location: index.php?message=delete_error');
    }
} else {
    header('Location: index.php?message=delete_error');
}

mysqli_close($conn);
exit();
?>