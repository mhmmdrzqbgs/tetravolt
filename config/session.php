<?php
session_start();

// Timeout sesi (30 menit)
$timeout_duration = 1800;

// Cek apakah pengguna memiliki sesi aktif & sudah login
if (!isset($_SESSION['id_pengguna']) || !isset($_SESSION['peran']) || !isset($_SESSION['is_logged_in'])) {
    header("Location: ../../login/index.php?pesan=harus_login");
    exit();
}

// Cek timeout sesi
if (isset($_SESSION['last_activity'])) {
    $waktu_idle = time() - $_SESSION['last_activity'];
    if ($waktu_idle > $timeout_duration) {
        session_unset();
        session_destroy();
        header("Location: ../../login/index.php?pesan=sesi_habis");
        exit();
    }
}

// Perbarui waktu aktivitas terakhir
$_SESSION['last_activity'] = time();

// Cek peran pengguna untuk akses halaman berdasarkan folder/URL
$path = $_SERVER['REQUEST_URI'];

if (strpos($path, "/admin/") !== false && $_SESSION['peran'] !== 'admin') {
    die("❌ Akses ditolak: khusus Admin.");
}

if (strpos($path, "/kasir/") !== false && $_SESSION['peran'] !== 'kasir') {
    die("❌ Akses ditolak: khusus Kasir.");
}

if (strpos($path, "/gudang/") !== false && $_SESSION['peran'] !== 'gudang') {
    die("❌ Akses ditolak: khusus Gudang.");
}

// Perbarui cookie sesi agar tidak logout jika aktif
setcookie("session_id", session_id(), [
    "expires" => time() + $timeout_duration,
    "path" => "/",
    "secure" => false, // set true jika sudah pakai HTTPS
    "httponly" => true
]);
?>
