<?php
session_start();
require_once '../config/koneksi.php';

$email      = $mysqli->real_escape_string($_POST['email']);
$kata_sandi = md5($_POST['kata_sandi']); // Hash MD5

$query  = "SELECT * FROM pengguna WHERE email = '$email' AND kata_sandi = '$kata_sandi' LIMIT 1";
$result = $mysqli->query($query);

if ($result && $result->num_rows === 1) {
    $data = $result->fetch_assoc();

    $_SESSION['id_pengguna']    = $data['id_pengguna'];
    $_SESSION['nama']           = $data['nama'];
    $_SESSION['email']          = $data['email'];
    $_SESSION['peran']          = $data['peran']; // admin, kasir, gudang
    $_SESSION['is_logged_in']   = true;
    $_SESSION['last_activity']  = time();

    // Redirect sesuai peran
    switch ($data['peran']) {
        case 'admin':
            header('Location: ../admin/dashboard/index.php'); exit();
        case 'kasir':
            header('Location: ../kasir/dashboard/index.php'); exit();
        case 'gudang':
            header('Location: ../gudang/dashboard/index.php'); exit();
    }
} else {
    header("Location: index.php?pesan=Email atau kata sandi salah.");
    exit();
}
