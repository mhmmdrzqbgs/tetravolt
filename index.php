<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TetraVolt - Sistem Informasi Inventaris dan Penjualan Komponen Elektronika</title>
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/img/logo_kuning_rem.png" type="image/x-icon">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }
        .bg-hero {
            background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
        }
        .feature-card {
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .testimonial-card {
            transition: all 0.3s ease;
        }
        .testimonial-card:hover {
            transform: scale(1.03);
        }
        .cta-section {
            background: linear-gradient(135deg, #4F46E5 0%, #4338CA 100%);
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: #3B82F6;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .custom-shape-divider-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }
        .custom-shape-divider-bottom svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 50px;
        }
        .custom-shape-divider-bottom .shape-fill {
            fill: #FFFFFF;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header/Navbar -->
    <header class="bg-white shadow-sm fixed w-full z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <img src="assets/img/logo_kuning_rem.png" alt="ElektroStock Logo" class="h-10 w-auto mr-3">
                    <span class="text-xl font-bold text-blue-800">TetraVolt</span>
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="#beranda" class="nav-link text-gray-700 hover:text-blue-600 font-medium">Beranda</a>
                    <a href="#fitur" class="nav-link text-gray-700 hover:text-blue-600 font-medium">Fitur</a>
                    <a href="#keunggulan" class="nav-link text-gray-700 hover:text-blue-600 font-medium">Keunggulan</a>
                    <a href="#testimoni" class="nav-link text-gray-700 hover:text-blue-600 font-medium">Testimoni</a>
                    <a href="#kontak" class="nav-link text-gray-700 hover:text-blue-600 font-medium">Kontak</a>
                </nav>
                
                <!-- Login Button -->
                <div>
                    <a href="login/index.php" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-300 shadow-md">
                        <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="menu-toggle" class="text-gray-500 hover:text-blue-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="md:hidden hidden py-3 mt-3 border-t border-gray-200">
                <div class="flex flex-col space-y-2">
                    <a href="#beranda" class="text-gray-700 hover:text-blue-600 font-medium py-2">Beranda</a>
                    <a href="#fitur" class="text-gray-700 hover:text-blue-600 font-medium py-2">Fitur</a>
                    <a href="#keunggulan" class="text-gray-700 hover:text-blue-600 font-medium py-2">Keunggulan</a>
                    <a href="#testimoni" class="text-gray-700 hover:text-blue-600 font-medium py-2">Testimoni</a>
                    <a href="#kontak" class="text-gray-700 hover:text-blue-600 font-medium py-2">Kontak</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="beranda" class="bg-hero relative pt-24 pb-20 md:pt-32 md:pb-32">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 text-center md:text-left mb-8 md:mb-0">
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white leading-tight mb-4">
                        Sistem Manajemen Inventaris & Penjualan 
                        <span class="text-yellow-300">Komponen Elektronika</span>
                    </h1>
                    <p class="text-blue-100 text-lg md:text-xl mb-8">
                        Kelola stok, pantau penjualan, dan tingkatkan efisiensi bisnis komponen elektronika Anda dengan sistem terintegrasi kami.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center md:justify-start space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="login/index.php" class="px-6 py-3 bg-white text-blue-700 font-semibold rounded-lg hover:bg-gray-100 transition duration-300 shadow-lg inline-flex items-center justify-center">
                            <i class="fas fa-sign-in-alt mr-2"></i> Masuk ke Sistem
                        </a>
                        <a href="#fitur" class="px-6 py-3 bg-transparent border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-blue-700 transition duration-300 inline-flex items-center justify-center">
                            <i class="fas fa-info-circle mr-2"></i> Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="md:w-1/2">
                    <img src="assets/img/dashboard.png" alt="Dashboard TetraVolt" class="rounded-lg shadow-2xl animate-float">
                </div>
            </div>
        </div>
        
        <div class="custom-shape-divider-bottom">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- Stats Counter -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="bg-blue-50 p-8 rounded-xl shadow-sm">
                    <div class="text-4xl font-bold text-blue-600 mb-2 counter">1500+</div>
                    <p class="text-gray-600">Komponen Terkelola</p>
                </div>
                <div class="bg-green-50 p-8 rounded-xl shadow-sm">
                    <div class="text-4xl font-bold text-green-600 mb-2 counter">98%</div>
                    <p class="text-gray-600">Akurasi Stok</p>
                </div>
                <div class="bg-purple-50 p-8 rounded-xl shadow-sm">
                    <div class="text-4xl font-bold text-purple-600 mb-2 counter">30%</div>
                    <p class="text-gray-600">Peningkatan Efisiensi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur Section -->
    <section id="fitur" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Fitur Utama Sistem</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Kelola bisnis komponen elektronika Anda dengan fitur-fitur canggih yang dirancang untuk meningkatkan efisiensi dan produktivitas.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Fitur 1 -->
                <div class="bg-white p-6 rounded-xl shadow-md feature-card">
                    <div class="bg-blue-100 inline-flex p-3 rounded-full mb-4">
                        <i class="fas fa-box-open text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Manajemen Inventaris</h3>
                    <p class="text-gray-600 mb-4">Kelola stok komponen elektronika dengan mudah, catat setiap pergerakan stok, dan pantau stok minimum untuk mencegah kehabisan stok.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Pencatatan stok masuk dan keluar</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Peringatan stok minimum</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Kategorisasi komponen</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Fitur 2 -->
                <div class="bg-white p-6 rounded-xl shadow-md feature-card">
                    <div class="bg-red-100 inline-flex p-3 rounded-full mb-4">
                        <i class="fas fa-shopping-cart text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Transaksi Penjualan</h3>
                    <p class="text-gray-600 mb-4">Proses transaksi penjualan secara real-time dengan antarmuka yang intuitif dan pembaruan stok otomatis.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Point of Sale (POS) yang mudah digunakan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Pembuatan faktur otomatis</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Perhitungan otomatis & diskon</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Fitur 3 -->
                <div class="bg-white p-6 rounded-xl shadow-md feature-card">
                    <div class="bg-yellow-100 inline-flex p-3 rounded-full mb-4">
                        <i class="fas fa-truck text-2xl text-yellow-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Manajemen Restok</h3>
                    <p class="text-gray-600 mb-4">Kelola proses restok dengan efisien dan catat setiap pembelian komponen dari supplier.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Pencatatan pembelian stok</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Pemantauan supplier</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Historis pembelian</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Fitur 4 -->
                <div class="bg-white p-6 rounded-xl shadow-md feature-card">
                    <div class="bg-purple-100 inline-flex p-3 rounded-full mb-4">
                        <i class="fas fa-chart-bar text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Laporan & Analisis</h3>
                    <p class="text-gray-600 mb-4">Dapatkan wawasan bisnis melalui laporan komprehensif tentang penjualan, stok, dan pengadaan.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Laporan penjualan harian, mingguan & bulanan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Analisis produk terlaris</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Laporan keuntungan</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Fitur 5 -->
                <div class="bg-white p-6 rounded-xl shadow-md feature-card">
                    <div class="bg-green-100 inline-flex p-3 rounded-full mb-4">
                        <i class="fas fa-users text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Manajemen Pengguna</h3>
                    <p class="text-gray-600 mb-4">Atur akses pengguna dengan peran yang berbeda seperti admin, kasir, dan staf gudang.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Manajemen peran & otentikasi</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Pembatasan akses berdasarkan peran</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Log aktivitas pengguna</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Fitur 6 -->
                <div class="bg-white p-6 rounded-xl shadow-md feature-card">
                    <div class="bg-indigo-100 inline-flex p-3 rounded-full mb-4">
                        <i class="fas fa-desktop text-2xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Dashboard Interaktif</h3>
                    <p class="text-gray-600 mb-4">Pantau kinerja bisnis Anda dari dashboard yang informatif dan mudah dipahami.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Visualisasi data penjualan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Notifikasi stok rendah</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span>Statistik kinerja harian</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Section -->
    <section id="keunggulan" class="py-16 bg-blue-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Keunggulan Sistem Kami</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Mengapa memilih ElektroStock untuk mengelola inventaris dan penjualan komponen elektronika Anda?</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="flex flex-col space-y-8">
                    <!-- Keunggulan 1 -->
                    <div class="flex items-start bg-white p-6 rounded-xl shadow-sm transition-all duration-300 hover:shadow-md">
                        <div class="bg-blue-500 text-white p-3 rounded-full mr-4">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Responsif & Cepat</h3>
                            <p class="text-gray-600">Sistem yang ringan dan cepat dengan waktu muat halaman yang minimal, sehingga memudahkan akses dari berbagai perangkat.</p>
                        </div>
                    </div>
                    
                    <!-- Keunggulan 2 -->
                    <div class="flex items-start bg-white p-6 rounded-xl shadow-sm transition-all duration-300 hover:shadow-md">
                        <div class="bg-green-500 text-white p-3 rounded-full mr-4">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Keamanan Terjamin</h3>
                            <p class="text-gray-600">Dilengkapi dengan sistem keamanan berlapis untuk melindungi data penting bisnis Anda dari akses yang tidak sah.</p>
                        </div>
                    </div>
                    
                    <!-- Keunggulan 3 -->
                    <div class="flex items-start bg-white p-6 rounded-xl shadow-sm transition-all duration-300 hover:shadow-md">
                        <div class="bg-purple-500 text-white p-3 rounded-full mr-4">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Pembaruan Otomatis</h3>
                            <p class="text-gray-600">Sistem yang selalu diperbarui dengan fitur terbaru dan perbaikan keamanan tanpa biaya tambahan.</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex flex-col space-y-8">
                    <!-- Keunggulan 4 -->
                    <div class="flex items-start bg-white p-6 rounded-xl shadow-sm transition-all duration-300 hover:shadow-md">
                        <div class="bg-red-500 text-white p-3 rounded-full mr-4">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Responsif Mobile</h3>
                            <p class="text-gray-600">Antarmuka yang dioptimalkan untuk perangkat seluler, sehingga Anda dapat mengakses sistem dari mana saja.</p>
                        </div>
                    </div>
                    
                    <!-- Keunggulan 5 -->
                    <div class="flex items-start bg-white p-6 rounded-xl shadow-sm transition-all duration-300 hover:shadow-md">
                        <div class="bg-yellow-500 text-white p-3 rounded-full mr-4">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Dukungan Pelanggan</h3>
                            <p class="text-gray-600">Tim dukungan yang siap membantu Anda dengan respons cepat untuk menyelesaikan masalah teknis.</p>
                        </div>
                    </div>
                    
                    <!-- Keunggulan 6 -->
                    <div class="flex items-start bg-white p-6 rounded-xl shadow-sm transition-all duration-300 hover:shadow-md">
                        <div class="bg-indigo-500 text-white p-3 rounded-full mr-4">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Mudah Dikustomisasi</h3>
                            <p class="text-gray-600">Fleksibel untuk menyesuaikan dengan kebutuhan spesifik bisnis komponen elektronika Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni Section -->
    <section id="testimoni" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Apa Kata Pengguna Kami</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Lihat bagaimana sistem kami membantu bisnis komponen elektronika lainnya dalam meningkatkan efisiensi dan keuntungan.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-gray-50 p-6 rounded-xl shadow-sm testimonial-card">
                    <div class="text-yellow-500 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="text-gray-600 mb-6">
                        "Sistem ini telah meningkatkan akurasi inventaris kami hingga 98%. Sangat merekomendasikan untuk bisnis komponen elektronika yang ingin bertumbuh dengan manajemen yang lebih baik."
                    </p>
                    <div class="flex items-center">
                        <div class="bg-purple-100 h-12 w-12 rounded-full flex items-center justify-center mr-4">
                            <span class="text-purple-700 font-bold">AS</span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">Andi Santoso</h4>
                            <p class="text-sm text-gray-500">Robot Parts, Bandung</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Screenshot Preview -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Tampilan Sistem</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Lihat bagaimana antarmuka sistem kami yang intuitif dan mudah digunakan</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Screenshot 1 -->
                <div class="bg-white p-3 rounded-xl shadow-md hover:shadow-lg transition duration-300">
                    <img src="assets/img/dashboard.png" alt="Dashboard" class="rounded-lg w-full">
                    <div class="mt-4 px-2">
                        <h3 class="font-semibold text-gray-800">Dashboard Utama</h3>
                        <p class="text-gray-600 text-sm">Tampilan dashboard dengan ringkasan data dan statistik penting</p>
                    </div>
                </div>
                
                <!-- Screenshot 2 -->
                <div class="bg-white p-3 rounded-xl shadow-md hover:shadow-lg transition duration-300">
                    <img src="assets/img/produk.png" alt="Produk" class="rounded-lg w-full">
                    <div class="mt-4 px-2">
                        <h3 class="font-semibold text-gray-800">Manajemen Produk</h3>
                        <p class="text-gray-600 text-sm">Halaman pengelolaan dan pencarian produk yang komprehensif</p>
                    </div>
                </div>
                
                <!-- Screenshot 3 -->
                <div class="bg-white p-3 rounded-xl shadow-md hover:shadow-lg transition duration-300">
                    <img src="assets/img/penjualan.png" alt="POS" class="rounded-lg w-full">
                    <div class="mt-4 px-2">
                        <h3 class="font-semibold text-gray-800">Sistem Penjualan (POS)</h3>
                        <p class="text-gray-600 text-sm">Antarmuka penjualan yang cepat dan mudah digunakan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-16 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Mulai Kelola Inventaris Elektronika Anda Sekarang!</h2>
            <p class="max-w-2xl mx-auto mb-8 text-indigo-100">Tingkatkan efisiensi bisnis dan kurangi kesalahan inventaris dengan sistem manajemen yang terintegrasi.</p>
            <a href="login/index.php" class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-lg hover:bg-indigo-50 transition duration-300 shadow-lg">
                <i class="fas fa-sign-in-alt mr-2"></i> Masuk Sekarang
            </a>
            <div class="mt-8 flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-6">
                <div class="flex items-center">
                    <i class="fas fa-headset text-2xl mr-2 text-indigo-200"></i>
                    <span>Dukungan Teknis 24/7</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-sync text-2xl mr-2 text-indigo-200"></i>
                    <span>Pembaruan Berkala</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-shield-alt text-2xl mr-2 text-indigo-200"></i>
                    <span>Keamanan Data Terjamin</span>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Pertanyaan yang Sering Diajukan</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Jawaban untuk pertanyaan yang sering ditanyakan tentang sistem kami</p>
            </div>
            
            <div class="max-w-3xl mx-auto">
                <!-- FAQ Item 1 -->
                <div class="mb-6 border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Apakah sistem ini cocok untuk toko elektronika skala kecil?</h3>
                    <p class="text-gray-600">Ya, sistem ini dirancang agar fleksibel dan dapat digunakan oleh bisnis elektronika dari berbagai skala, termasuk toko kecil hingga distributor besar.</p>
                </div>
                
                <!-- FAQ Item 2 -->
                <div class="mb-6 border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Bagaimana dengan keamanan data pada sistem ini?</h3>
                    <p class="text-gray-600">Sistem kami menggunakan enkripsi data, autentikasi pengguna yang kuat, dan pembatasan akses berdasarkan peran untuk memastikan data bisnis Anda aman setiap saat.</p>
                </div>
                
                <!-- FAQ Item 3 -->
                <div class="mb-6 border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Apakah sistem dapat diakses dari perangkat seluler?</h3>
                    <p class="text-gray-600">Ya, sistem kami dirancang dengan desain responsif sehingga dapat diakses dan digunakan dengan baik dari berbagai perangkat, termasuk smartphone dan tablet.</p>
                </div>
                
                <!-- FAQ Item 4 -->
                <div class="mb-6 border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Berapa kapasitas maksimum produk yang dapat dikelola?</h3>
                    <p class="text-gray-600">Sistem dapat mengelola ribuan produk tanpa masalah performa. Beberapa klien kami mengelola lebih dari 10.000 komponen elektronika dalam sistem.</p>
                </div>
                
                <!-- FAQ Item 5 -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Apakah ada pelatihan untuk menggunakan sistem ini?</h3>
                    <p class="text-gray-600">Ya, kami menyediakan panduan pengguna, video tutorial, dan dukungan teknis untuk membantu Anda membiasakan diri dengan semua fitur sistem.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak Section -->
    <section id="kontak" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Hubungi Kami</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Punya pertanyaan atau ingin mengetahui lebih lanjut? Jangan ragu untuk menghubungi kami.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Kirim Pesan</h3>
                    <form>
                        <div class="mb-4">
                            <label for="nama" class="block text-gray-700 text-sm font-medium mb-2">Nama Lengkap</label>
                            <input type="text" id="nama" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="mb-4">
                            <label for="email" class="block text-gray-700 text-sm font-medium mb-2">Email</label>
                            <input type="email" id="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="mb-4">
                            <label for="subject" class="block text-gray-700 text-sm font-medium mb-2">Subjek</label>
                            <input type="text" id="subject" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="mb-6">
                            <label for="pesan" class="block text-gray-700 text-sm font-medium mb-2">Pesan</label>
                            <textarea id="pesan" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition duration-300">Kirim Pesan</button>
                    </form>
                </div>
                
                <div class="flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Informasi Kontak</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="bg-blue-100 p-3 rounded-full mr-4">
                                    <i class="fas fa-map-marker-alt text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Alamat</h4>
                                    <p class="text-gray-600">Jl. Elektronika No. 123, Kota Kudus, Jawa Tengah, Indonesia 12345</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-blue-100 p-3 rounded-full mr-4">
                                    <i class="fas fa-phone-alt text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Telepon</h4>
                                    <p class="text-gray-600">+62 123 4567 890</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-blue-100 p-3 rounded-full mr-4">
                                    <i class="fas fa-envelope text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Email</h4>
                                    <p class="text-gray-600">support@tetravolt.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-blue-100 p-3 rounded-full mr-4">
                                    <i class="fas fa-clock text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Jam Kerja</h4>
                                    <p class="text-gray-600">Senin - Jumat: 08.00 - 17.00 WIB<br>Sabtu: 09.00 - 15.00 WIB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Ikuti Kami</h3>
                        <div class="flex space-x-4">
                            <a href="#" class="bg-blue-600 text-white p-3 rounded-full hover:bg-blue-700 transition duration-300">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="bg-gray-500 text-white p-3 rounded-full hover:bg-sky-600 transition duration-300">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="bg-red-600 text-white p-3 rounded-full hover:bg-red-700 transition duration-300">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="#" class="bg-pink-600 text-white p-3 rounded-full hover:bg-pink-700 transition duration-300">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div>
                    <div class="flex items-center mb-4">
                        <img src="assets/img/logo_kuning_rem.png" alt="ElektroStock Logo" class="h-10 w-auto mr-3">
                        <span class="text-xl font-bold text-white">TetraVolt</span>
                    </div>
                    <p class="text-gray-400 mb-4">Sistem manajemen inventaris dan penjualan komponen elektronika terpercaya untuk bisnis Anda.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-white">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#beranda" class="text-gray-400 hover:text-white transition duration-300">Beranda</a></li>
                        <li><a href="#fitur" class="text-gray-400 hover:text-white transition duration-300">Fitur</a></li>
                        <li><a href="#keunggulan" class="text-gray-400 hover:text-white transition duration-300">Keunggulan</a></li>
                        <li><a href="#testimoni" class="text-gray-400 hover:text-white transition duration-300">Testimoni</a></li>
                        <li><a href="#kontak" class="text-gray-400 hover:text-white transition duration-300">Kontak</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-white">Layanan</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Manajemen Inventaris</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Sistem Penjualan</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Laporan Analitik</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Dukungan Teknis</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Training Pengguna</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-white">Hubungi Kami</h3>
                    <ul class="space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-2 text-gray-400"></i>
                            <span class="text-gray-400">Jl. Elektronika No. 123, Kota Kudus, Jawa Tengah, Indonesia</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone-alt mt-1 mr-2 text-gray-400"></i>
                            <span class="text-gray-400">+62 123 4567 890</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-envelope mt-1 mr-2 text-gray-400"></i>
                            <span class="text-gray-400">support@tetravolt.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-10 pt-6 text-center text-gray-400">
                <p>&copy; 2025 TetraVolt. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="back-to-top" class="fixed bottom-6 right-6 bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center shadow-lg z-50 hidden hover:bg-blue-700 transition duration-300">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Javascript -->
    <script>
        // Mobile Menu Toggle
        document.getElementById('menu-toggle').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
        
        // Smooth Scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                const mobileMenu = document.getElementById('mobile-menu');
                if (!mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                }
            });
        });
        
        // Back to Top Button
        window.addEventListener('scroll', function() {
            const backToTopButton = document.getElementById('back-to-top');
            if (window.pageYOffset > 300) {
                backToTopButton.classList.remove('hidden');
            } else {
                backToTopButton.classList.add('hidden');
            }
        });
        
        document.getElementById('back-to-top').addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Animation for stats counters
        const counters = document.querySelectorAll('.counter');
        const speed = 200; // Kecepatan animasi
        
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText.replace(/[^\d]/g, '');
                const inc = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + inc) + '+';
                    setTimeout(updateCount, 1);
                } else {
                    counter.innerText = target + '+';
                }
            };
            
            counter.setAttribute('data-target', counter.innerText.replace(/[^\d]/g, ''));
            updateCount();
        });
    </script>
</body>
</html>