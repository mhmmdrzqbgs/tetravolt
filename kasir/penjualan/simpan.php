<?php
include '../../config/session.php';
include '../../config/koneksi.php';

// Data dari form
$id_pengguna = $_SESSION['id_pengguna'];
$tanggal = date('Y-m-d H:i:s');
$produk = $_POST['produk'];
$harga_jual = $_POST['harga_jual'];
$jumlah = $_POST['jumlah'];
$subtotal = $_POST['subtotal'];

// Hitung total harga dan total modal
$total_harga = array_sum($subtotal);
$total_modal = 0;
foreach ($produk as $index => $id_produk) {
    $getProduk = $mysqli->query("SELECT harga_beli FROM produk WHERE id_produk = $id_produk")->fetch_assoc();
    $total_modal += $getProduk['harga_beli'] * $jumlah[$index];
}
$keuntungan = $total_harga - $total_modal;

// Simpan ke tabel penjualan
$mysqli->query("INSERT INTO penjualan (id_pengguna, tanggal_penjualan, total_harga, total_modal, keuntungan) VALUES ('$id_pengguna', '$tanggal', '$total_harga', '$total_modal', '$keuntungan')");

// Ambil id_penjualan yang baru saja disimpan
$id_penjualan = $mysqli->insert_id;

// Simpan ke detail_penjualan
foreach ($produk as $index => $id_produk) {
    $hjual = $harga_jual[$index];
    $jml = $jumlah[$index];
    $sub = $subtotal[$index];

    // Ambil harga beli
    $getProduk = $mysqli->query("SELECT harga_beli, stok FROM produk WHERE id_produk = $id_produk")->fetch_assoc();
    $hbeli = $getProduk['harga_beli'];

    // Insert detail_penjualan
    $mysqli->query("INSERT INTO detail_penjualan (id_penjualan, id_produk, jumlah, harga_jual, harga_beli, subtotal, total_modal_produk) 
                    VALUES ('$id_penjualan', '$id_produk', '$jml', '$hjual', '$hbeli', '$sub', '".($hbeli * $jml)."')");

    // Update stok produk
    $mysqli->query("UPDATE produk SET stok = stok - $jml WHERE id_produk = $id_produk");

    // Insert log stok
    $mysqli->query("INSERT INTO log_stok (id_produk, jenis, jumlah, sumber, keterangan, id_pengguna, dibuat_pada) 
                    VALUES ('$id_produk', 'keluar', '$jml', 'penjualan', 'Penjualan ID: $id_penjualan', '$id_pengguna', '$tanggal')");
}

// Redirect
header('Location: index.php');
exit;
?>
