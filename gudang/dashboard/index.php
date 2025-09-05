<?php 
include '../../config/session.php'; 
include '../../config/koneksi.php';  

if ($_SESSION['peran'] != 'gudang') {   
    header('Location: ../index.php');   
    exit; 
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
    <title>Dashboard Gudang - Sistem Manajemen Inventori</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include '../includes/header.php'; ?>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Favicon -->
    <link rel="shortcut icon" href="../../assets/img/logo_kuning_rem.png" type="image/x-icon">
    <!-- Custom CSS -->
    <style>
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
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
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.8;
            }
        }
        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <!-- Header/Navbar -->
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
                            <i class="fas fa-user-tag text-gray-500 mr-1"></i>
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
        <?php if ($stok_rendah): ?>
            <div class="bg-yellow-100 border-l-4 border-orange-500 p-4 mb-6 rounded-md shadow-sm animate-pulse">
                <div class="flex items-center">
                    <div class="flex-shrink-0 text-orange-500">
                        <i class="fas fa-exclamation-triangle fa-lg"></i>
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
                                <i class="fas fa-plus-circle mr-1"></i>
                                Restok Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Menu Section Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Menu Gudang</h2>
        </div>

        <!-- Menu Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Manajemen Produk -->
            <a href="../produk/index.php" class="block">
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg overflow-hidden shadow-md card-hover">
                    <div class="p-5">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-white">Manajemen Produk</h3>
                                <p class="text-green-100 mt-1 text-sm">Kelola data produk dan stok</p>
                            </div>
                            <div class="bg-white bg-opacity-75 rounded-lg p-3">
                                <i class="fas fa-boxes text-green-700 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-green-600 py-3 px-5">
                        <div class="flex items-center justify-between text-white group">
                            <span>Akses Menu</span>
                            <i class="fas fa-chevron-right transform group-hover:translate-x-1 transition duration-300"></i>
                        </div>
                    </div>
                </div>
            </a>
            
            <!-- Restok Barang -->
            <a href="../restok/index.php" class="block">
                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg overflow-hidden shadow-md card-hover">
                    <div class="p-5">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-white">Restok Barang</h3>
                                <p class="text-yellow-100 mt-1 text-sm">Catat pembelian & pemasokan komponen</p>
                            </div>
                            <div class="bg-white bg-opacity-75 rounded-lg p-3 relative">
                                <i class="fas fa-truck-loading text-yellow-700 text-2xl"></i>
                                <?php if ($stok_rendah): ?>
                                <span class="notification-badge"><?= $total_produk_stok_rendah ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-600 py-3 px-5">
                        <div class="flex items-center justify-between text-white group">
                            <span>Akses Menu</span>
                            <i class="fas fa-chevron-right transform group-hover:translate-x-1 transition duration-300"></i>
                        </div>
                    </div>
                </div>
            </a>
            
            <!-- Laporan -->
            <a href="../laporan/index.php" class="block">
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg overflow-hidden shadow-md card-hover">
                    <div class="p-5">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-white">Laporan</h3>
                                <p class="text-purple-100 mt-1 text-sm">Monitoring stok minimum dan laporan restok</p>
                            </div>
                            <div class="bg-white bg-opacity-75 rounded-lg p-3">
                                <i class="fas fa-chart-line text-purple-700 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-purple-600 py-3 px-5">
                        <div class="flex items-center justify-between text-white group">
                            <span>Lihat Laporan</span>
                            <i class="fas fa-chevron-right transform group-hover:translate-x-1 transition duration-300"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Info Tentang Aplikasi -->
        <div class="mt-8 bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Gudang</h2>
            <div class="prose max-w-none">
                <p class="text-gray-600">Halaman ini menampilkan informasi penting untuk pengelolaan gudang. Pantau stok minimum untuk menghindari kehabisan stok, dan catat setiap pembelian barang untuk memperbarui data inventori dengan akurat.</p>
                
                <div class="mt-4 bg-blue-50 p-4 rounded-md">
                    <p class="text-sm text-gray-700"><strong>Tip:</strong> Lakukan pengecekan stok secara berkala dan pastikan data produk selalu diperbarui untuk memudahkan pencarian dan pelaporan.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Scripts -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // User menu toggle
        const userMenuButton = document.getElementById('userMenuButton');
        const userMenu = document.getElementById('userMenu');
        
        if (userMenuButton && userMenu) {
            userMenuButton.addEventListener('click', function() {
                userMenu.classList.toggle('hidden');
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!userMenuButton.contains(e.target) && !userMenu.contains(e.target)) {
                    userMenu.classList.add('hidden');
                }
            });
        }
        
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