<?php
require_once '../includes/session.php';
require_once '../includes/functions.php';
requireLogin();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

mysqli_query($conn, "DELETE FROM barang_masuk WHERE id_barang = '$id'");
mysqli_query($conn, "DELETE FROM barang_keluar WHERE id_barang = '$id'");

if (deleteBarang($id)) {
    mysqli_close($conn);
    header('Location: index.php?message=delete_success'); 
} else {
    mysqli_close($conn);
    header('Location: index.php?message=error');
}
exit();
?>