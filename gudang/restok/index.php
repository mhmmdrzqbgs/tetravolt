<?php
include '../../config/session.php';
include '../../config/koneksi.php';

// Cek peran
if ($_SESSION['peran'] != 'gudang') {
    $_SESSION['pesan'] = [
        'tipe' => 'danger',
        'isi' => 'Anda tidak memiliki hak akses ke halaman ini!'
    ];
    header('Location: ../index.php');
    exit;
}

// Ambil parameter sorting jika ada
$sort_by = $_GET['sort'] ?? 'tanggal_desc'; // default: tanggal terbaru

// Tentukan ORDER BY berdasarkan parameter sort
switch ($sort_by) {
    case 'date_asc':
        $order_by = 'r.tanggal_restok ASC';
        break;
    case 'total_desc':
        $order_by = 'r.total_pengeluaran DESC';
        break;
    case 'total_asc':
        $order_by = 'r.total_pengeluaran ASC';
        break;
    default:
        $order_by = 'r.tanggal_restok DESC';
}

// Ambil data semua restok dengan sorting dinamis
$restok = mysqli_query($mysqli, "
    SELECT r.*, p.nama AS nama_pengguna
    FROM restok r
    JOIN pengguna p ON r.id_pengguna = p.id_pengguna
    ORDER BY $order_by
");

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
        $nama_produk = isset($row['nama_produk']) ? $row['nama_produk'] : (isset($row['nama']) ? $row['nama'] : 'Produk #' . $row['id']);

        $produk_stok_rendah[] = $nama_produk . ' (' . $row['stok'] . ' pcs)';
        $counter++;
        if ($counter >= 5) {
            break; // Batasi maksimal 5 produk untuk notifikasi
        }
    }
}

// Hitung jumlah total produk dengan stok rendah untuk badge notifikasi
$total_produk_stok_rendah = mysqli_num_rows($query_stok);

// Hitung total pengeluaran bulan ini
$bulan_ini = date('Y-m');
$query_total_bulan = mysqli_query($mysqli, "
    SELECT SUM(total_pengeluaran) as total 
    FROM restok 
    WHERE DATE_FORMAT(tanggal_restok, '%Y-%m') = '$bulan_ini'
");
$total_bulan = mysqli_fetch_assoc($query_total_bulan)['total'] ?? 0;

// Hitung jumlah restok bulan ini
$query_jumlah_bulan = mysqli_query($mysqli, "
    SELECT COUNT(*) as jumlah 
    FROM restok 
    WHERE DATE_FORMAT(tanggal_restok, '%Y-%m') = '$bulan_ini'
");
$jumlah_bulan = mysqli_fetch_assoc($query_jumlah_bulan)['jumlah'] ?? 0;

// Header title untuk template
$pageTitle = "Data Restok";
include '../includes/header.php';
include '../includes/navbar.php';
?>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: {
                        50: '#f0f9ff',
                        100: '#e0f2fe',
                        200: '#bae6fd',
                        300: '#7dd3fc',
                        400: '#38bdf8',
                        500: '#0ea5e9',
                        600: '#0284c7',
                        700: '#0369a1',
                        800: '#075985',
                        900: '#0c4a6e',
                    }
                }
            }
        }
    }
</script>

<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-6">
        <!-- Breadcrumb -->
        <nav class="flex mb-5" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="../../gudang/dashboard/index.php" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-2"></i>
                        Beranda
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Data Restok</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header dan Tombol Tambah -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-4 md:mb-0">
                <i class="fas fa-boxes mr-2 text-blue-500"></i>Data Restok
            </h1>
            <div class="flex flex-col sm:flex-row gap-2">
                <a href="../dashboard/index.php" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Dashboard
                </a>
                <a href="tambah.php" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-plus-circle mr-2"></i>
                    Tambah Restok
                </a>
            </div>
        </div>

        <!-- Pesan/Alert -->
        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') : ?>
            <div id="alert-success" class="flex p-4 mb-6 text-green-800 border-l-4 border-green-500 bg-green-50 rounded-md shadow-sm" role="alert">
                <i class="fas fa-check-circle flex-shrink-0 w-5 h-5 mr-2"></i>
                <div class="ml-3 text-sm font-medium">
                    Data restok berhasil disimpan!
                </div>
                <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-100 inline-flex h-8 w-8 items-center justify-center" onclick="document.getElementById('alert-success').style.display = 'none'">
                    <span class="sr-only">Tutup</span>
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>

        <!-- Kartu Informasi -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Kartu Ringkasan Bulan Ini -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-calendar-check mr-2 text-blue-500"></i>Ringkasan Bulan Ini
                </h3>
                <div class="flex justify-between items-center mt-4">
                    <div class="text-center">
                        <span class="block text-2xl font-bold text-gray-800"><?= $jumlah_bulan ?></span>
                        <span class="text-sm text-gray-500">Total Restok</span>
                    </div>
                    <div class="text-center">
                        <span class="block text-2xl font-bold text-blue-600">Rp <?= number_format($total_bulan, 0, ',', '.'); ?></span>
                        <span class="text-sm text-gray-500">Total Pengeluaran</span>
                    </div>
                </div>
            </div>

            <!-- Kartu Aktivitas Terbaru -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm col-span-1 md:col-span-2 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-exclamation-triangle mr-2 text-amber-500"></i>Status Stok Produk
                </h3>

                <?php if ($stok_rendah) : ?>
                    <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-md">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-amber-500"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-amber-700 font-medium">
                                    Ada <?= $total_produk_stok_rendah ?> produk yang perlu direstok segera!
                                </p>
                                <ul class="mt-2 text-sm text-amber-600 list-disc list-inside">
                                    <?php foreach ($produk_stok_rendah as $produk): ?>
                                        <li><?= htmlspecialchars($produk) ?></li>
                                    <?php endforeach; ?>

                                    <?php if ($total_produk_stok_rendah > 5): ?>
                                        <li class="font-medium">Dan <?= $total_produk_stok_rendah - 5 ?> produk lainnya...</li>
                                    <?php endif; ?>
                                </ul>
                                <div class="mt-3">
                                    <a href="../produk/index.php?filter=minimum" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-arrow-right mr-1"></i> Lihat semua produk yang perlu direstok
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="flex items-center justify-center h-32 bg-green-50 rounded-md">
                        <div class="text-center">
                            <i class="fas fa-check-circle text-green-500 text-4xl mb-2"></i>
                            <p class="text-green-700 font-medium">Semua stok produk dalam keadaan baik</p>
                            <p class="text-sm text-green-600 mt-1">Tidak ada produk yang memerlukan restok saat ini</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tabel Data Restok -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-list mr-2 text-blue-500"></i>Daftar Restok
                </h3>
                <a href="../../cetak/laporan.php" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <i class="fas fa-file-excel mr-1"></i>Ekspor Laporan
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-12">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal Restok
                                <a href="?sort=<?= $sort_by == 'date_asc' ? 'tanggal_desc' : 'date_asc' ?>" class="ml-1 text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-sort<?= $sort_by == 'date_asc' ? '-up' : ($sort_by == 'tanggal_desc' ? '-down' : '') ?>"></i>
                                </a>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Pengeluaran
                                <a href="?sort=<?= $sort_by == 'total_asc' ? 'total_desc' : 'total_asc' ?>" class="ml-1 text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-sort<?= $sort_by == 'total_asc' ? '-up' : ($sort_by == 'total_desc' ? '-down' : '') ?>"></i>
                                </a>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admin</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-28">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($restok) > 0):
                            while ($row = mysqli_fetch_assoc($restok)) :
                        ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= $no++; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($row['nama_supplier']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?= date('d F Y', strtotime($row['tanggal_restok'])); ?></div>
                                        <div class="text-xs text-gray-500"><?= date('H:i', strtotime($row['tanggal_restok'])); ?> WIB</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">Rp <?= number_format($row['total_pengeluaran'], 0, ',', '.'); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= htmlspecialchars($row['nama_pengguna']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="detail.php?id=<?= $row['id_restok']; ?>" class="text-blue-600 hover:text-blue-900 mr-3">
                                            <i class="fas fa-eye"></i>
                                            <span class="ml-1">Detail</span>
                                        </a>
                                        <a href="#" onclick="printRestok(<?= $row['id_restok']; ?>)" class="text-gray-600 hover:text-gray-900">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php
                            endwhile;
                        else:
                            ?>
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                        </svg>
                                        <h3 class="mt-2 text-lg font-medium text-gray-900">Tidak ada data restok</h3>
                                        <p class="mt-1 text-sm text-gray-500">Belum ada data restok yang tersedia saat ini.</p>
                                        <div class="mt-6">
                                            <a href="tambah.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                <i class="fas fa-plus-circle mr-2"></i>Tambah Restok Sekarang
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination (jika diperlukan) -->
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6 flex items-center justify-between">
                <div class="flex-1 flex justify-between sm:hidden">
                    <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Sebelumnya
                    </a>
                    <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Berikutnya
                    </a>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium"><?= mysqli_num_rows($restok) ?></span> dari <span class="font-medium"><?= mysqli_num_rows($restok) ?></span> data
                        </p>
                    </div>
                    <!-- Uncomment and modify if you have pagination
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Previous</span>
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <span aria-current="page" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">1</span>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">2</a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">3</a>
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Next</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </nav>
                    </div>
                    -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk mencetak detail restok
        function printRestok(id) {
            window.open('../../cetak/print.php?id=' + id, '_blank', 'width=800,height=600');
        }

        // Auto-dismiss alert setelah 5 detik
        setTimeout(function() {
            const alert = document.getElementById('alert-success');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 1s';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 1000);
            }
        }, 5000);
    </script>
</body>

<?php include '../includes/footer.php'; ?>