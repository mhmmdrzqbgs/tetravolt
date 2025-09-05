<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "tetravolt";

// Membuat koneksi
$mysqli = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

// Set zona waktu ke WIB (Waktu Indonesia Barat)
$mysqli->query("SET time_zone = '+07:00'");

// Atau alternatif lain untuk PHP:
date_default_timezone_set('Asia/Jakarta');
?>