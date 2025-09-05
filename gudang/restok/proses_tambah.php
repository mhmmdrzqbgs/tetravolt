<?php
include '../../config/session.php';
include '../../config/koneksi.php';

if ($_SESSION['peran'] != 'gudang') {
    header('Location: ../index.php');
    exit;
}

$nama_supplier = $_POST['nama_supplier'];
$id_produk = $_POST['id_produk'];
$jumlah = $_POST['jumlah'];
$harga_beli = $_POST['harga_beli'];
$tanggal = date('Y-m-d H:i:s');
$id_pengguna = $_SESSION['id_pengguna'];

// Hitung total pengeluaran
$total_pengeluaran = 0;
for ($i = 0; $i < count($id_produk); $i++) {
    $total_pengeluaran += $jumlah[$i] * $harga_beli[$i];
}

// 1. Insert ke tabel restok
mysqli_query($mysqli, "INSERT INTO restok (nama_supplier, tanggal_restok, total_pengeluaran, id_pengguna) 
    VALUES ('$nama_supplier', '$tanggal', '$total_pengeluaran', '$id_pengguna')");

$id_restok = mysqli_insert_id($mysqli);

// 2. Insert ke detail_restok
for ($i = 0; $i < count($id_produk); $i++) {
    $subtotal = $jumlah[$i] * $harga_beli[$i];

    mysqli_query($mysqli, "INSERT INTO detail_restok (id_restok, id_produk, jumlah, harga_beli, subtotal) 
        VALUES ('$id_restok', '$id_produk[$i]', '$jumlah[$i]', '$harga_beli[$i]', '$subtotal')");

    // 3. Update stok produk
    mysqli_query($mysqli, "UPDATE produk SET stok = stok + {$jumlah[$i]} WHERE id_produk = '{$id_produk[$i]}'");

    // 4. Insert ke log_stok
    mysqli_query($mysqli, "INSERT INTO log_stok (id_produk, jenis, jumlah, sumber, keterangan, id_pengguna, dibuat_pada)
        VALUES ('{$id_produk[$i]}', 'masuk', '{$jumlah[$i]}', 'Restok', 'Restok dari {$nama_supplier}', '$id_pengguna', '$tanggal')");
}

header('Location: index.php?pesan=sukses');
