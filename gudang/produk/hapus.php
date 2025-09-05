<?php
include '../../config/session.php';
include '../../config/koneksi.php';

if ($_SESSION['peran'] != 'gudang') {
    header('Location: ../index.php');
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($mysqli, "DELETE FROM produk WHERE id_produk = '$id'");

if ($query) {
    header('Location: index.php?pesan=sukses_hapus');
} else {
    header('Location: index.php?pesan=gagal_hapus');
}
?>
