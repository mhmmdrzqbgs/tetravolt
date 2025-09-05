<?php
include '../../config/session.php';
include '../../config/koneksi.php';

// Cek role admin
if ($_SESSION['peran'] != 'kasir') {
    header('Location: ../index.php');
    exit;
}

// Ambil data penjualan
$penjualan = $mysqli->query("SELECT p.*, u.nama FROM penjualan p JOIN pengguna u ON p.id_pengguna = u.id_pengguna ORDER BY p.tanggal_penjualan DESC");

// Cek stok rendah untuk notifikasi
$stok_rendah = false;
$produk_stok_rendah = [];
$query_stok = mysqli_query($mysqli, "SELECT * FROM produk WHERE stok <= stok_minimum ORDER BY stok ASC");
if (mysqli_num_rows($query_stok) > 0) {
    $stok_rendah = true;
    $counter = 0;
    while ($row = mysqli_fetch_assoc($query_stok)) {
        // Pastikan kolom 'nama_produk' tersedia dalam tabel
        $nama_produk = isset($row['nama_produk']) ? $row['nama_produk'] : (isset($row['nama']) ? $row['nama'] : 'Produk #' . $row['id_produk']);

        $produk_stok_rendah[] = $nama_produk . ' (' . $row['stok'] . ' ' . $row['satuan'] . ')';
        $counter++;
        if ($counter >= 5) {
            break; // Batasi maksimal 5 produk untuk notifikasi
        }
    }
}

// Hitung jumlah total produk dengan stok rendah untuk badge notifikasi
$total_produk_stok_rendah = mysqli_num_rows($query_stok);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#3b82f6',
                    secondary: '#64748b',
                    danger: '#ef4444',
                    warning: '#f59e0b',
                    success: '#10b981',
                }
            }
        }
    }
</script>

<body class="bg-gray-50 min-h-screen">

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <!-- Breadcrumb -->
        <nav class="flex mb-5" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="../../kasir/dashboard/index.php"
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-2"></i>
                        Beranda
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Data Penjualan</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header dan Notifikasi -->
        <div class="mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
                <div class="flex items-center mb-4 sm:mb-0">
                    <h1 class="text-2xl font-bold text-gray-800">Data Penjualan</h1>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="../dashboard/index.php"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Dashboard
                    </a>
                    <a href="tambah.php"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Penjualan
                    </a>
                </div>
            </div>

            <!-- Alert Notifikasi -->
            <?php if (isset($_GET['pesan'])): ?>
                <?php if ($_GET['pesan'] == 'sukses_tambah'): ?>
                    <div class="rounded-md bg-green-50 p-4 mb-4 border border-green-200" id="alert-success">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">Penjualan berhasil ditambahkan</p>
                            </div>
                            <div class="ml-auto pl-3">
                                <div class="-mx-1.5 -my-1.5">
                                    <button type="button"
                                        onclick="document.getElementById('alert-success').style.display='none'"
                                        class="inline-flex bg-green-50 rounded-md p-1.5 text-green-500 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php elseif ($_GET['pesan'] == 'sukses_hapus'): ?>
                    <div class="rounded-md bg-green-50 p-4 mb-4 border border-green-200" id="alert-success">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">Penjualan berhasil dihapus</p>
                            </div>
                            <div class="ml-auto pl-3">
                                <div class="-mx-1.5 -my-1.5">
                                    <button type="button"
                                        onclick="document.getElementById('alert-success').style.display='none'"
                                        class="inline-flex bg-green-50 rounded-md p-1.5 text-green-500 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($stok_rendah): ?>
                <div class="rounded-md bg-yellow-50 p-4 mb-4 border border-yellow-200" id="alert-warning">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-yellow-800">
                                <strong>Perhatian!</strong> Beberapa produk memiliki stok di bawah minimum, segera lakukan
                                restok!
                            </p>
                            <div class="mt-2 text-sm text-yellow-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    <?php foreach ($produk_stok_rendah as $produk): ?>
                                        <li><?= htmlspecialchars($produk) ?></li>
                                    <?php endforeach; ?>
                                    <?php if ($total_produk_stok_rendah > 5): ?>
                                        <li>dan <?= $total_produk_stok_rendah - 5 ?> produk lainnya...</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="ml-auto pl-3">
                            <div class="-mx-1.5 -my-1.5">
                                <button type="button"
                                    onclick="document.getElementById('alert-warning').style.display='none'"
                                    class="inline-flex bg-yellow-50 rounded-md p-1.5 text-yellow-500 hover:bg-yellow-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Filter dan Pencarian -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari Penjualan</label>
                    <div class="bmt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="search"
                            class="bg-white focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md"
                            placeholder="Cari berdasarkan tanggal atau petugas...">
                    </div>
                </div>
                <div class="w-full md:w-1/4">
                    <label for="bulan" class="block text-sm font-medium text-gray-700 mb-1">Filter Bulan</label>
                    <select id="bulan"
                        class="bg-white mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="">Semua Bulan</option>
                        <option value="01">Januari</option>
                        <option value="02">Februari</option>
                        <option value="03">Maret</option>
                        <option value="04">April</option>
                        <option value="05">Mei</option>
                        <option value="06">Juni</option>
                        <option value="07">Juli</option>
                        <option value="08">Agustus</option>
                        <option value="09">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>
                <div class="w-full md:w-1/4">
                    <label for="tahun" class="block text-sm font-medium text-gray-700 mb-1">Filter Tahun</label>
                    <select id="tahun"
                        class="bg-white mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="">Semua Tahun</option>
                        <option value="2025">2025</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabel Penjualan -->
        <div class="bg-white shadow overflow-hidden rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="tabelPenjualan">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal Penjualan</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Petugas</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Harga</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Keuntungan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php
                        $no = 1;
                        if ($penjualan->num_rows > 0) {
                            while ($row = $penjualan->fetch_assoc()) {
                        ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $no++; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?= date('d/m/Y H:i', strtotime($row['tanggal_penjualan'])); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            <?= htmlspecialchars($row['nama']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="font-medium text-gray-900">
                                            Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Rp <?= number_format($row['keuntungan'], 0, ',', '.'); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    Tidak ada data penjualan yang tersedia
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div
            class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 mt-4 rounded-lg shadow">
            <div class="flex-1 flex justify-between sm:hidden">
                <a href="#"
                    class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Sebelumnya
                </a>
                <a href="#"
                    class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Selanjutnya
                </a>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Menampilkan <span class="font-medium">1</span> sampai <span
                            class="font-medium"><?= $penjualan->num_rows ?></span> dari <span
                            class="font-medium"><?= $penjualan->num_rows ?></span> data
                    </p>
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        <a href="#"
                            class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Sebelumnya</span>
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <a href="#" aria-current="page"
                            class="z-10 bg-blue-50 border-blue-500 text-blue-600 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                            1
                        </a>
                        <a href="#"
                            class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Selanjutnya</span>
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="modal-hapus" class="fixed z-10 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
                id="modal-backdrop"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div
                            class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Konfirmasi Hapus
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    Apakah Anda yakin ingin menghapus data penjualan ini? Tindakan ini tidak dapat dibatalkan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <a id="btn-hapus" href="#"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Hapus
                    </a>
                    <button type="button" onclick="tutupModal()"
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk filter dan pencarian
        document.addEventListener('DOMContentLoaded', function() {
            const inputSearch = document.getElementById('search');
            const selectBulan = document.getElementById('bulan');
            const selectTahun = document.getElementById('tahun');
            const tabel = document.getElementById('tabelPenjualan');
            const rows = tabel.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            function filterTable() {
                const searchText = inputSearch.value.toLowerCase();
                const bulanFilter = selectBulan.value;
                const tahunFilter = selectTahun.value;

                for (let i = 0; i < rows.length; i++) {
                    const row = rows[i];
                    const cells = row.getElementsByTagName('td');

                    if (cells.length > 0) {
                        const tanggalPenjualan = cells[1].textContent.toLowerCase();
                        const petugas = cells[2].textContent.toLowerCase();

                        // Ekstrak tanggal dari format 'dd/mm/yyyy'
                        const dateParts = /(\d{2})\/(\d{2})\/(\d{4})/.exec(tanggalPenjualan);

                        let matchBulan = true;
                        let matchTahun = true;

                        if (dateParts && dateParts.length >= 4) {
                            const bulan = dateParts[2];
                            const tahun = dateParts[3];

                            matchBulan = bulanFilter === '' || bulan === bulanFilter;
                            matchTahun = tahunFilter === '' || tahun === tahunFilter;
                        }

                        const matchSearch = tanggalPenjualan.includes(searchText) || petugas.includes(searchText);

                        row.style.display = (matchSearch && matchBulan && matchTahun) ? '' : 'none';
                    }
                }
            }

            inputSearch.addEventListener('keyup', filterTable);
            selectBulan.addEventListener('change', filterTable);
            selectTahun.addEventListener('change', filterTable);

            // Otomatis sembunyikan alert setelah 5 detik
            setTimeout(function() {
                const alerts = document.querySelectorAll('[id^="alert-"]');
                alerts.forEach(function(alert) {
                    alert.style.display = 'none';
                });
            }, 5000);
        });

        // Fungsi untuk modal konfirmasi hapus
        function konfirmasiHapus(id) {
            const modal = document.getElementById('modal-hapus');
            const btnHapus = document.getElementById('btn-hapus');

            modal.classList.remove('hidden');
            btnHapus.href = 'hapus.php?id=' + id;
        }

        function tutupModal() {
            const modal = document.getElementById('modal-hapus');
            modal.classList.add('hidden');
        }

        // Menutup modal jika mengklik background
        document.getElementById('modal-backdrop').addEventListener('click', tutupModal);
    </script>

    <?php include '../includes/footer.php'; ?>
</body>

</html>