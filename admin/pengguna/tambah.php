<?php
include '../../config/session.php';
include '../../config/koneksi.php';

// Cek jika pengguna bukan admin, redirect ke halaman index
if ($_SESSION['peran'] != 'admin') {
  header('Location: ../index.php');
  exit;
}

// Cek stok minimum
$stok_minimum = mysqli_query($mysqli, "SELECT * FROM produk WHERE stok <= stok_minimum");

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

// Inisialisasi variabel pesan
$pesan = '';
$tipe_pesan = '';

// Proses form ketika di-submit
if (isset($_POST['simpan'])) {
  // Validasi input
  $nama = mysqli_real_escape_string($mysqli, trim($_POST['nama']));
  $email = mysqli_real_escape_string($mysqli, trim($_POST['email']));
  $kata_sandi = $_POST['kata_sandi'];
  $peran = mysqli_real_escape_string($mysqli, $_POST['peran']);

  // Validasi email format
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $pesan = "Format email tidak valid!";
    $tipe_pesan = "error";
  }
  // Cek apakah email sudah terdaftar
  else {
    $cek_email = mysqli_query($mysqli, "SELECT * FROM pengguna WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
      $pesan = "Email sudah terdaftar!";
      $tipe_pesan = "error";
    } else {
      // Validasi password (minimal 6 karakter)
      if (strlen($kata_sandi) < 6) {
        $pesan = "Kata sandi harus minimal 6 karakter!";
        $tipe_pesan = "error";
      } else {
        // Hash password
        $kata_sandi_hash = password_hash($kata_sandi, PASSWORD_DEFAULT);

        // Simpan data ke database
        $simpan = mysqli_query($mysqli, "INSERT INTO pengguna (nama, email, kata_sandi, peran) 
                            VALUES ('$nama', '$email', '$kata_sandi_hash', '$peran')");

        if ($simpan) {
          $pesan = "Data pengguna berhasil disimpan!";
          $tipe_pesan = "success";

          // Redirect setelah 2 detik
          header("refresh:2;url=index.php");
        } else {
          $pesan = "Gagal menyimpan data: " . mysqli_error($mysqli);
          $tipe_pesan = "error";
        }
      }
    }
  }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Pengguna - Panel Admin</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome untuk ikon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
  <!-- Header & Navbar akan diinclude dari file terpisah -->

  <div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-5" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
          <a href="../../admin/dashboard/index.php"
            class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
            <i class="fas fa-home mr-2"></i>
            Beranda
          </a>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
              viewBox="0 0 6 10">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 9 4-4-4-4" />
            </svg>
            <a href="../../admin/pengguna/index.php" class="ml-1 text-sm font-medium text-gray-500 md:ml-2 hover:text-blue-600">Kelola Pengguna</a>
          </div>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
              viewBox="0 0 6 10">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 9 4-4-4-4" />
            </svg>
            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Tambah Pengguna</span>
          </div>
        </li>
      </ol>
    </nav>

    <!-- Judul Halaman -->
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-user-plus mr-2"></i> Tambah Pengguna
      </h1>
    </div>

    <!-- Alert/Notifikasi -->
    <?php if (!empty($pesan)): ?>
      <div
        class="mb-4 px-4 py-3 rounded-lg <?php echo $tipe_pesan === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
        <div class="flex items-center">
          <i class="fas <?php echo $tipe_pesan === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-2"></i>
          <span><?php echo $pesan; ?></span>
        </div>
      </div>
    <?php endif; ?>

    <!-- Form Tambah Pengguna -->
    <div class="bg-white shadow-md rounded-lg p-6">
      <form method="POST" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Nama -->
          <div>
            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
              Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-user text-gray-400"></i>
              </div>
              <input type="text" id="nama" name="nama" required
                class="bg-white border pl-10 block w-full rounded-md border-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"
                value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>"
                placeholder="Masukkan nama lengkap">
            </div>
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
              Email <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-envelope text-gray-400"></i>
              </div>
              <input type="email" id="email" name="email" required
                class="bg-white border pl-10 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"
                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                placeholder="contoh@email.com">
            </div>
          </div>

          <!-- Kata Sandi -->
          <div>
            <label for="kata_sandi" class="block text-sm font-medium text-gray-700 mb-1">
              Kata Sandi <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-lock text-gray-400"></i>
              </div>
              <input type="password" id="kata_sandi" name="kata_sandi" required
                class="bg-white border pl-10 block w-full rounded-md border-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"
                placeholder="Minimal 6 karakter">
              <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <button type="button" id="togglePassword" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>
            <p class="mt-1 text-xs text-gray-500">Kata sandi harus minimal 6 karakter</p>
          </div>

          <!-- Peran -->
          <div>
            <label for="peran" class="block text-sm font-medium text-gray-700 mb-1">
              Peran <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-user-tag text-gray-400"></i>
              </div>
              <select id="peran" name="peran" required
                class="bg-white border pl-10 block w-full rounded-md border-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                <option value="" disabled <?php echo !isset($_POST['peran']) ? 'selected' : ''; ?>>Pilih peran</option>
                <option value="admin" <?php echo (isset($_POST['peran']) && $_POST['peran'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                <option value="kasir" <?php echo (isset($_POST['peran']) && $_POST['peran'] == 'kasir') ? 'selected' : ''; ?>>Kasir</option>
                <option value="gudang" <?php echo (isset($_POST['peran']) && $_POST['peran'] == 'gudang') ? 'selected' : ''; ?>>Gudang</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
          <a href="index.php"
            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-md text-gray-700 transition-colors flex items-center">
            <i class="fas fa-times mr-2"></i> Batal
          </a>
          <button type="reset"
            class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 rounded-md text-white transition-colors flex items-center">
            <i class="fas fa-eraser mr-2"></i> Reset
          </button>
          <button type="submit" name="simpan"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-md text-white transition-colors flex items-center">
            <i class="fas fa-save mr-2"></i> Simpan
          </button>
        </div>
      </form>
    </div>

    <!-- Tips Penggunaan -->
    <div class="mt-6 p-4 border-l-4 border-blue-500 bg-blue-50 text-blue-800 rounded-md">
      <h3 class="font-semibold flex items-center">
        <i class="fas fa-info-circle mr-2"></i> Tips Pengisian Form
      </h3>
      <ul class="mt-2 space-y-1 text-sm list-disc list-inside pl-2">
        <li>Pastikan email yang dimasukkan belum terdaftar dalam sistem</li>
        <li>Gunakan kata sandi yang kuat (kombinasi huruf, angka, dan simbol)</li>
        <li>Peran menentukan hak akses yang dimiliki pengguna dalam sistem</li>
      </ul>
    </div>
  </div>

  <!-- Script untuk toggle password visibility -->
  <script>
    document.getElementById('togglePassword').addEventListener('click', function () {
      const passwordInput = document.getElementById('kata_sandi');
      const icon = this.querySelector('i');

      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    });
  </script>

  <?php include '../includes/footer.php'; ?>