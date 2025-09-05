<?php include '../includes/header.php'; ?>
  <!-- Custom CSS -->
  <style>
    .card-stats {
      transition: all 0.3s ease;
    }

    .card-stats:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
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

<body class="bg-gray-100 font-sans">
  <!-- Include necessary PHP files -->
  <?php
  include '../../config/session.php';
  include '../../config/koneksi.php';

  // Cek status login, redirect ke halaman login jika belum login
  if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../../login.php");
    exit();
  }

  // Tanggal Indonesia
  setlocale(LC_TIME, 'id_ID.utf8', 'id_ID', 'id');
  $hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
  $bulan = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
  $tanggal = $hari[date('w')] . ', ' . date('j') . ' ' . $bulan[date('n')] . ' ' . date('Y');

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
  ?>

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
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-1" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
              <span class="mr-1">Peran:</span><span
                class="font-semibold"><?= ucfirst(htmlspecialchars($_SESSION['peran'])); ?></span>
            </span>
          </p>
        </div>

        <div class="text-center md:text-right bg-blue-50 p-3 rounded-lg">
          <p class="text-sm text-gray-700 font-medium"><?= $tanggal ?></p>
          <p class="text-sm text-gray-600"><?= date('H:i') ?> WIB</p>
        </div>
      </div>
    </div>

    <!-- Menu Section Header -->
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-xl font-bold text-gray-800">Menu Akses Cepat</h2>
    </div>

    <!-- Menu Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6">
      <!-- KASIR SECTION -->
      <a href="../penjualan/index.php" class="block">
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-lg overflow-hidden shadow-md card-stats">
          <div class="p-5">
            <div class="flex justify-between items-center">
              <div>
                <h3 class="text-lg font-semibold text-white">Transaksi Penjualan</h3>
                <p class="text-red-100 mt-1 text-sm">Lakukan dan pantau penjualan harian</p>
              </div>
              <div class="bg-white bg-opacity-75 rounded-lg p-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-700" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                  </path>
                </svg>
              </div>
            </div>
          </div>
          <div class="bg-red-600 py-3 px-5">
            <div class="flex items-center justify-between text-white group">
              <span>Akses Menu</span>
              <svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5 transform group-hover:translate-x-1 transition duration-300" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </div>
          </div>
        </div>
      </a>

      <!-- Laporan Section -->
      <a href="../laporan/index.php" class="block">
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg overflow-hidden shadow-md card-stats">
          <div class="p-5">
            <div class="flex justify-between items-center">
              <div>
                <h3 class="text-lg font-semibold text-white">Laporan</h3>
                <p class="text-indigo-100 mt-1 text-sm">Laporan penjualan dan transaksi</p>
              </div>
              <div class="bg-white bg-opacity-75 rounded-lg p-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-700" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                  </path>
                </svg>
              </div>
            </div>
          </div>
          <div class="bg-purple-600 py-3 px-5">
            <div class="flex items-center justify-between text-white group">
              <span>Lihat Laporan</span>
              <svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5 transform group-hover:translate-x-1 transition duration-300" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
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
        <p class="text-gray-600">Sistem Manajemen Inventori ini membantu Anda mengelola penjualan dan transaksi dengan
          lebih efektif. Lakukan transaksi penjualan, dan dapatkan laporan yang komprehensif untuk membantu pengambilan
          keputusan bisnis Anda.</p>

        <div class="mt-4 bg-blue-50 p-4 rounded-md">
          <p class="text-sm text-gray-700"><strong>Tip:</strong> Periksa laporan penjualan harian untuk melihat progres
            target penjualan dan performa produk terlaris.</p>
        </div>
      </div>
    </div>
  </div>
  </div>
  <!-- Script untuk notifikasi -->
</body>
  <!-- Footer -->
<?php include '../includes/footer.php'; ?>
