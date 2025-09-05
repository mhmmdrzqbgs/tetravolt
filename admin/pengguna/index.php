<?php
include '../../config/session.php';
include '../../config/koneksi.php';
include '../includes/header.php';

// Cek role admin 
if ($_SESSION['peran'] != 'admin') {
    header('Location: ../index.php');
    exit;
} // Cek stok rendah
$stok_rendah = false;
$query_stok = mysqli_query($mysqli, "SELECT * FROM produk");
while ($row = mysqli_fetch_assoc($query_stok)) {
    if ($row['stok'] <= $row['stok_minimum']) {
        $stok_rendah = true;
        break; // cukup ketemu 1 aja langsung berhenti
    }
}


// Ambil data pengguna 
$query = mysqli_query($mysqli, "SELECT * FROM pengguna ORDER BY dibuat_pada DESC");

// Hitung jumlah total pengguna
$total_pengguna = mysqli_num_rows($query);

// Hitung jumlah per peran
$query_admin = mysqli_query($mysqli, "SELECT COUNT(*) as total FROM pengguna WHERE peran = 'admin'");
$query_kasir = mysqli_query($mysqli, "SELECT COUNT(*) as total FROM pengguna WHERE peran = 'kasir'");
$query_gudang = mysqli_query($mysqli, "SELECT COUNT(*) as total FROM pengguna WHERE peran = 'gudang'");

$jumlah_admin = mysqli_fetch_assoc($query_admin)['total'];
$jumlah_kasir = mysqli_fetch_assoc($query_kasir)['total'];
$jumlah_gudang = mysqli_fetch_assoc($query_gudang)['total'];
?>

<head>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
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
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Kelola Pengguna</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Pengguna</h1>
                <p class="text-gray-600 mt-1">Tambah, edit, atau hapus pengguna sistem</p>
            </div>

            <div class="mt-4 sm:mt-0">
                <a href="tambah.php"
                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Tambah Pengguna
                </a>
            </div>
        </div>

        <!-- Kartu statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-sm font-medium text-gray-600">Total Pengguna</h2>
                        <p class="text-lg font-semibold text-gray-800"><?= $total_pengguna ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-sm font-medium text-gray-600">Admin</h2>
                        <p class="text-lg font-semibold text-gray-800"><?= $jumlah_admin ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-100 rounded-md p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-sm font-medium text-gray-600">Kasir</h2>
                        <p class="text-lg font-semibold text-gray-800"><?= $jumlah_kasir ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-100 rounded-md p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-sm font-medium text-gray-600">Gudang</h2>
                        <p class="text-lg font-semibold text-gray-800"><?= $jumlah_gudang ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel dengan kartu -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Daftar Pengguna</h3>

                    <div class="mt-3 sm:mt-0 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" id="searchInput"
                            class="bg-white pl-10 pr-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Cari pengguna...">
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full" id="userTable">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">#
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                Email</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                Peran</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                Dibuat Pada</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 table-hover">
                        <?php $no = 1;
                        while ($data = mysqli_fetch_assoc($query)): ?>
                            <tr class="bg-white hover:bg-gray-50 transition-all">
                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900"><?= $no++; ?></td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800 font-medium">
                                    <div class="flex items-center">
                                        <div
                                            class="flex-shrink-0 h-8 w-8 flex items-center justify-center rounded-full bg-blue-100 text-blue-600">
                                            <?= strtoupper(substr($data['nama'], 0, 1)); ?>
                                        </div>
                                        <div class="ml-3">
                                            <?= htmlspecialchars($data['nama']); ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                    <?= htmlspecialchars($data['email']); ?>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                    <?php if ($data['peran'] == 'admin'): ?>
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Admin
                                        </span>
                                    <?php elseif ($data['peran'] == 'kasir'): ?>
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Kasir
                                        </span>
                                    <?php elseif ($data['peran'] == 'gudang'): ?>
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                            Gudang
                                        </span>
                                    <?php else: ?>
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            <?= htmlspecialchars($data['peran']); ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                    <?php
                                    $date = new DateTime($data['dibuat_pada']);
                                    echo $date->format('d M Y - H:i');
                                    ?>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 text-right">
                                    <div class="flex justify-end space-x-2">
                                        <a href="edit.php?id=<?= $data['id_pengguna']; ?>"
                                            class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1 rounded-md transition-all inline-flex items-center"
                                            title="Edit Pengguna">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                            <span class="ml-1 hidden sm:inline">Edit</span>
                                        </a>

                                        <a href="#"
                                            onclick="konfirmasiHapus(<?= $data['id_pengguna']; ?>, '<?= htmlspecialchars($data['nama']); ?>')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md transition-all inline-flex items-center"
                                            title="Hapus Pengguna">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span class="ml-1 hidden sm:inline">Hapus</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                        <?php if ($no == 1): // Tidak ada data ?>
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400 mb-2"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                        <span>Belum ada data pengguna</span>
                                        <a href="tambah.php"
                                            class="mt-3 text-blue-600 hover:text-blue-800 font-medium">Tambah Pengguna
                                            Sekarang</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Footer tabel dengan paginasi -->
            <div class="px-4 py-3 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                <div class="flex-1 flex justify-between sm:hidden">
                    <a href="#"
                        class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Previous
                    </a>
                    <a href="#"
                        class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Next
                    </a>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing <span class="font-medium">1</span> to <span
                                class="font-medium"><?= ($no - 1) ?></span> of <span
                                class="font-medium"><?= ($no - 1) ?></span> results
                        </p>
                    </div>
                    <div>
                        <!-- Pagination buttons -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="modalHapus" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg max-w-md w-full p-6">
            <div class="text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-red-600 mx-auto mb-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
                <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus pengguna <strong
                        id="namaPengguna"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="flex justify-end space-x-3">
                <button id="batalHapus"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md transition-all">
                    Batal
                </button>
                <a id="konfirmasiHapusBtn" href="#"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md transition-all">
                    Ya, Hapus
                </a>
            </div>
        </div>
    </div>
</body>
<script>
    // Fungsi untuk filter tabel
    document.getElementById('searchInput').addEventListener('keyup', function () {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById('searchInput');
        filter = input.value.toUpperCase();
        table = document.getElementById('userTable');
        tr = table.getElementsByTagName('tr');

        for (i = 1; i < tr.length; i++) {
            // Cek semua kolom (nama, email, peran)
            let found = false;
            for (let j = 1; j <= 3; j++) {
                td = tr[i].getElementsByTagName('td')[j];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }
            }

            if (found) {
                tr[i].style.display = '';
            } else {
                tr[i].style.display = 'none';
            }
        }
    });

    // Fungsi untuk modal hapus
    function konfirmasiHapus(id, nama) {
        document.getElementById('namaPengguna').textContent = nama;
        document.getElementById('konfirmasiHapusBtn').href = 'hapus.php?id=' + id;
        document.getElementById('modalHapus').classList.remove('hidden');
    }

    document.getElementById('batalHapus').addEventListener('click', function () {
        document.getElementById('modalHapus').classList.add('hidden');
    });

    // Klik di luar modal akan menutup modal
    document.getElementById('modalHapus').addEventListener('click', function (e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });
</script>
<?php include '../includes/footer.php'; ?>