<?php 
// Pastikan session sudah dimulai dan koneksi database tersedia
include '../../config/session.php'; 
include '../../config/koneksi.php'; 

// Cek status login, redirect ke halaman login jika belum login
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../../login.php");
    exit();
}

// Cek stok rendah 
$stok_rendah = false;
$produk_stok_rendah = [];
$query_stok = mysqli_query($mysqli, "SELECT * FROM produk WHERE stok <= stok_minimum ORDER BY stok ASC");
if (mysqli_num_rows($query_stok) > 0) {
    $stok_rendah = true;
    $counter = 0;
    while ($row = mysqli_fetch_assoc($query_stok)) {
        // Pastikan kolom 'nama_produk' tersedia dalam tabel
        $nama_produk = isset($row['nama_produk']) ? $row['nama_produk'] : 
                      (isset($row['nama']) ? $row['nama'] : 'Produk #' . $row['id']);
        
        $produk_stok_rendah[] = $nama_produk . ' (' . $row['stok'] . ' pcs)';
        $counter++;
        if ($counter >= 5) {
            break; // Batasi maksimal 5 produk untuk notifikasi
        }
    }
}

// Hitung jumlah total produk dengan stok rendah untuk badge notifikasi
$total_produk_stok_rendah = mysqli_num_rows($query_stok);

// Tanggal Indonesia
setlocale(LC_TIME, 'id_ID.utf8', 'id_ID', 'id');
$hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
$bulan = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
$tanggal = $hari[date('w')].', '.date('j').' '.$bulan[date('n')].' '.date('Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen Inventori</title>
    <?php include '../includes/header.php'; ?>
    <!-- Tambahkan icon favicon -->
    <link rel="shortcut icon" href="../../assets/img/logo_kuning_rem.png" type="image/x-icon">
    <!-- Tambahkan CSS tambahan -->
    <style>
        .card-stats {
            transition: all 0.3s ease;
        }
        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            padding: 3px 6px;
            border-radius: 50%;
            background-color: red;
            color: white;
            font-size: 0.7rem;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <!-- Main Navigation -->
    <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-6">
        <!-- Welcome Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h1 class="text-2xl font-bold text-gray-800">Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</h1>
                    <p class="text-gray-600 mt-1">
                        <span class="inline-flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="mr-1">Peran:</span><span class="font-semibold"><?= ucfirst(htmlspecialchars($_SESSION['peran'])); ?></span>
                        </span>
                    </p>
                </div>
                
                <div class="text-center md:text-right bg-blue-50 p-3 rounded-lg">
                    <p class="text-sm text-gray-700 font-medium"><?= $tanggal ?></p>
                    <p class="text-sm text-gray-600"><?= date('H:i') ?> WIB</p>
                </div>
            </div>
        </div>
        
        <!-- Stok Rendah Alert -->
        <?php if ($stok_rendah && ($_SESSION['peran'] == 'admin' || $_SESSION['peran'] == 'gudang')) : ?>
            <div class="bg-yellow-100 border-l-4 border-orange-500 p-4 mb-6 rounded-md shadow-sm animate-pulse">
                <div class="flex items-center">
                    <div class="flex-shrink-0 text-orange-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="font-bold text-yellow-800">Peringatan Stok Produk</p>
                        <p class="text-sm text-yellow-700 mt-1">
                            Terdapat <span class="font-bold"><?= $total_produk_stok_rendah ?></span> produk dengan stok di bawah minimum, segera lakukan restok!
                            <?php if(!empty($produk_stok_rendah)): ?>
                                <br>Produk: <strong><?= implode(', ', $produk_stok_rendah) ?></strong>
                                <?php if(count($produk_stok_rendah) < $total_produk_stok_rendah): ?> 
                                    dan <?= $total_produk_stok_rendah - count($produk_stok_rendah) ?> produk lainnya...
                                <?php endif; ?>
                            <?php endif; ?>
                        </p>
                        <div class="mt-3">
                            <a href="../restok/index.php" class="bg-orange-500 hover:bg-orange-600 text-white py-1 px-4 rounded-md text-sm font-medium inline-flex items-center transition duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Restok Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Menu Section Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Menu Akses Cepat</h2>
            <?php if ($_SESSION['peran'] == 'admin'): ?>
            <?php endif; ?>
        </div>

        <!-- Menu Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php if ($_SESSION['peran'] == 'admin'): ?>
            <!-- ADMIN SECTION -->
            <a href="../pengguna/index.php" class="block">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg overflow-hidden shadow-md card-stats">
                    <div class="p-5">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-white">Kelola Pengguna</h3>
                                <p class="text-blue-100 mt-1 text-sm">Tambah, edit, atau hapus pengguna</p>
                            </div>
                            <div class="bg-white bg-opacity-75 rounded-lg p-3 relative">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-blue-600 py-3 px-5">
                        <div class="flex items-center justify-between text-white group">
                            <span>Akses Menu</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:translate-x-1 transition duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </a>
            <?php endif; ?>

            <?php if ($_SESSION['peran'] == 'admin' || $_SESSION['peran'] == 'gudang'): ?>
            <!-- GUDANG & ADMIN -->
            <a href="../produk/index.php" class="block">
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg overflow-hidden shadow-md card-stats">
                    <div class="p-5">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-white">Manajemen Produk</h3>
                                <p class="text-green-100 mt-1 text-sm">Kelola data produk dan stok minimum</p>
                            </div>
                            <div class="bg-white bg-opacity-75 rounded-lg p-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-green-600 py-3 px-5">
                        <div class="flex items-center justify-between text-white group">
                            <span>Akses Menu</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:translate-x-1 transition duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </a>
            
            <a href="../restok/index.php" class="block">
                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg overflow-hidden shadow-md card-stats">
                    <div class="p-5">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-white">Restok Produk</h3>
                                <p class="text-yellow-100 mt-1 text-sm">Catat pembelian & pemasokan komponen</p>
                            </div>
                            <div class="bg-white bg-opacity-75 rounded-lg p-3 relative">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <?php if ($stok_rendah): ?>
                                <span class="notification-badge"><?= $total_produk_stok_rendah ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-600 py-3 px-5">
                        <div class="flex items-center justify-between text-white group">
                            <span>Akses Menu</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:translate-x-1 transition duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </a>
            <?php endif; ?>

            <?php if ($_SESSION['peran'] == 'admin' || $_SESSION['peran'] == 'kasir'): ?>
            <!-- KASIR & ADMIN -->
            <a href="../penjualan/index.php" class="block">
                <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-lg overflow-hidden shadow-md card-stats">
                    <div class="p-5">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-white">Transaksi Penjualan</h3>
                                <p class="text-red-100 mt-1 text-sm">Lakukan dan pantau penjualan harian</p>
                            </div>
                            <div class="bg-white bg-opacity-75 rounded-lg p-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-red-600 py-3 px-5">
                        <div class="flex items-center justify-between text-white group">
                            <span>Akses Menu</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:translate-x-1 transition duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </a>
            <?php endif; ?>

            <!-- Semua role bisa lihat laporan -->
            <a href="../laporan/index.php" class="block">
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg overflow-hidden shadow-md card-stats">
                    <div class="p-5">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-white">Laporan</h3>
                                <p class="text-indigo-100 mt-1 text-sm">Laporan penjualan, restok, dan stok</p>
                            </div>
                            <div class="bg-white bg-opacity-75 rounded-lg p-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-purple-600 py-3 px-5">
                        <div class="flex items-center justify-between text-white group">
                            <span>Lihat Laporan</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:translate-x-1 transition duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Info Tentang Aplikasi -->
        <div class="mt-8 bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Tentang Aplikasi</h2>
            <div class="prose max-w-none">
                <p class="text-gray-600">Sistem Manajemen Inventori ini membantu Anda mengelola stok barang, penjualan, dan pembelian dengan lebih efektif. Pantau stok, lakukan transaksi penjualan, dan dapatkan laporan yang komprehensif untuk membantu pengambilan keputusan bisnis Anda.</p>
                
                <div class="mt-4 bg-blue-50 p-4 rounded-md">
                    <p class="text-sm text-gray-700"><strong>Tip:</strong> Pantau selalu peringatan stok minimum untuk menghindari kehabisan stok saat ada permintaan dari pelanggan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Script untuk notifikasi -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi card pada hover
        const cards = document.querySelectorAll('.card-stats');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.classList.add('transform', 'scale-105');
                this.style.transition = 'all 0.3s ease';
            });
            card.addEventListener('mouseleave', function() {
                this.classList.remove('transform', 'scale-105');
            });
        });

        // Hapus animasi pulse setelah 5 detik
        const alertBox = document.querySelector('.animate-pulse');
        if (alertBox) {
            setTimeout(() => {
                alertBox.classList.remove('animate-pulse');
            }, 5000);
        }
    });
    </script>
</body>
</html>