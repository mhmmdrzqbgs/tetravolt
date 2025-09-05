<?php
include '../../config/session.php';
include '../../config/koneksi.php';

if ($_SESSION['peran'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

$id = $_GET['id'];
$hapus = mysqli_query($mysqli, "DELETE FROM pengguna WHERE id_pengguna='$id'");

if ($hapus) {
    header('Location: index.php');
} else {
    echo "Gagal menghapus data.";
}
?>
