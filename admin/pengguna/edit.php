<?php
include '../../config/session.php';
include '../../config/koneksi.php';
include '../includes/header.php';

// Cek role admin 
if ($_SESSION['peran'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
$stok_rendah = false;
$query_stok = mysqli_query($mysqli, "SELECT * FROM produk");
while ($row = mysqli_fetch_assoc($query_stok)) {
    if ($row['stok'] <= $row['stok_minimum']) {
        $stok_rendah = true;
        break; // cukup ketemu 1 aja langsung berhenti
    }
}
// Ambil ID dari parameter URL
$id = $_GET['id'];
$query = mysqli_query($mysqli, "SELECT * FROM pengguna WHERE id_pengguna='$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan, redirect ke halaman index
if (!$data) {
    header('Location: index.php');
    exit;
}

// Cek notifikasi - untuk digunakan di navbar
$stok_rendah = false;
if (isset($mysqli)) {
    $query_stok = mysqli_query($mysqli, "SELECT COUNT(*) as total FROM produk WHERE stok <= stok_minimum");
    if ($query_stok) {
        $stok_count = mysqli_fetch_assoc($query_stok)['total'];
        if ($stok_count > 0) {
            $stok_rendah = true;
        }
    }
}

// Proses form update
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($mysqli, $_POST['nama']);
    $email = mysqli_real_escape_string($mysqli, $_POST['email']);
    $peran = mysqli_real_escape_string($mysqli, $_POST['peran']);

    if (!empty($_POST['kata_sandi'])) {
        $kata_sandi = password_hash($_POST['kata_sandi'], PASSWORD_DEFAULT);
        $update = mysqli_query($mysqli, "UPDATE pengguna SET nama='$nama', email='$email', kata_sandi='$kata_sandi', peran='$peran' WHERE id_pengguna='$id'");
    } else {
        $update = mysqli_query($mysqli, "UPDATE pengguna SET nama='$nama', email='$email', peran='$peran' WHERE id_pengguna='$id'");
    }

    if ($update) {
        header('Location: index.php?status=updated');
    } else {
        $error_message = "Gagal mengupdate data: " . mysqli_error($mysqli);
    }
}
?>

<head>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <!-- NAVBAR -->
    <?php include '../includes/navbar.php'; ?>

    <div class="container mx-auto px-4 py-6">
        <!-- Header dengan breadcrumb -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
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
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 9 4-4-4-4" />
                                </svg>
                                <a href="../../admin/pengguna/index.php"
                                    class="ml-1 text-sm font-medium text-gray-500 md:ml-2 hover:text-blue-600">Kelola
                                    Pengguna</a>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 9 4-4-4-4" />
                                </svg>
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Edit Pengguna</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-2xl font-bold text-gray-800">Edit Pengguna</h1>
                <p class="text-gray-600 mt-1">Perbarui informasi pengguna sistem</p>
            </div>

            <div class="mt-4 sm:mt-0">
                <a href="../../admin/pengguna/index.php"
                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-500 hover:bg-gray-600 text-white border border-gray-300 rounded-md focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="mx-auto">
            <?php if (isset($error_message)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md shadow-sm">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p><?= $error_message ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Informasi User Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                <div class="flex items-center bg-blue-50 p-6 border-b border-blue-100">
                    <div class="flex-shrink-0">
                        <div
                            class="h-16 w-16 rounded-full bg-blue-200 text-blue-600 flex items-center justify-center text-xl font-bold">
                            <?= strtoupper(substr($data['nama'], 0, 1)); ?>
                        </div>
                    </div>
                    <div class="ml-6">
                        <h2 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($data['nama']); ?></h2>
                        <p class="text-sm text-gray-600"><?= htmlspecialchars($data['email']); ?></p>
                        <p class="text-xs text-gray-500 mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full <?php
                            if ($data['peran'] == 'admin')
                                echo 'bg-green-100 text-green-800';
                            else if ($data['peran'] == 'kasir')
                                echo 'bg-yellow-100 text-yellow-800';
                            else if ($data['peran'] == 'gudang')
                                echo 'bg-purple-100 text-purple-800';
                            else
                                echo 'bg-gray-100 text-gray-800';
                            ?>">
                                <?= ucfirst($data['peran']); ?>
                            </span>
                            <span class="ml-2">ID: #<?= $data['id_pengguna']; ?></span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Panel -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden card-form">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-800">Form Edit Pengguna</h3>
                </div>

                <form method="POST" class="p-6">
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <!-- Nama Lengkap -->
                            <div>
                                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama
                                    Lengkap</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="nama" name="nama"
                                        value="<?= htmlspecialchars($data['nama']); ?>"
                                        class="bg-white form-input block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                        </svg>
                                    </div>
                                    <input type="email" id="email" name="email"
                                        value="<?= htmlspecialchars($data['email']); ?>"
                                        class="bg-white form-input block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        required>
                                </div>
                            </div>
                        </div>

                        <!-- Kata Sandi (Opsional) -->
                        <div>
                            <label for="kata_sandi" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi
                                (Kosongkan jika tidak ingin mengubah)</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input type="password" id="kata_sandi" name="kata_sandi"
                                    class="bg-white form-input block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition-all">
                                <button type="button" id="togglePassword"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Password harus terdiri dari minimal 6 karakter</p>
                        </div>

                        <!-- Peran -->
                        <div>
                            <label for="peran" class="block text-sm font-medium text-gray-700 mb-1">Peran</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                    </svg>
                                </div>
                                <select id="peran" name="peran"
                                    class="bg-white form-input block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition-all"
                                    required>
                                    <option value="admin" <?= ($data['peran'] == 'admin') ? 'selected' : ''; ?>>Admin
                                    </option>
                                    <option value="kasir" <?= ($data['peran'] == 'kasir') ? 'selected' : ''; ?>>Kasir
                                    </option>
                                    <option value="gudang" <?= ($data['peran'] == 'gudang') ? 'selected' : ''; ?>>Gudang
                                    </option>
                                </select>
                            </div>
                            <div class="grid grid-cols-3 gap-3 mt-3">
                                <div class="bg-green-50 p-3 rounded-md border border-green-100 text-center">
                                    <p class="text-xs font-medium text-green-800">Admin</p>
                                    <p class="text-xs text-green-600 mt-1">Akses penuh ke semua fitur</p>
                                </div>
                                <div class="bg-yellow-50 p-3 rounded-md border border-yellow-100 text-center">
                                    <p class="text-xs font-medium text-yellow-800">Kasir</p>
                                    <p class="text-xs text-yellow-600 mt-1">Akses transaksi dan laporan</p>
                                </div>
                                <div class="bg-purple-50 p-3 rounded-md border border-purple-100 text-center">
                                    <p class="text-xs font-medium text-purple-800">Gudang</p>
                                    <p class="text-xs text-purple-600 mt-1">Kelola produk dan stok</p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Buttons -->
                        <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                            <a href="index.php"
                                class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition-all">
                                Batal
                            </a>
                            <button type="submit" name="update"
                                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-all">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
<!-- JavaScript -->
<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function () {
        const passwordInput = document.getElementById('kata_sandi');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
    });

    // Notifikasi Dropdown
    document.getElementById('notifBtn').addEventListener('click', function () {
        document.getElementById('notificationDropdown').classList.toggle('hidden');
    });

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function (event) {
        const notifContainer = document.getElementById('notifDropdownContainer');

        if (!notifContainer.contains(event.target)) {
            document.getElementById('notificationDropdown').classList.add('hidden');
        }
    });
</script>
<?php include '../includes/footer.php'; ?>