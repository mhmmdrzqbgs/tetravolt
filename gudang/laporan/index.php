<?php
include '../../config/session.php';
include '../../config/koneksi.php';

// Cek role admin
if ($_SESSION['peran'] != 'gudang') {
    header('Location: ../index.php');
    exit;
}

// Filter Tanggal
$wherePenjualan = $whereRestok = "";
if (isset($_GET['dari']) && isset($_GET['sampai'])) {
    $dari = $_GET['dari'];
    $sampai = $_GET['sampai'];
    $wherePenjualan = "WHERE tanggal_penjualan BETWEEN '$dari' AND '$sampai'";
    $whereRestok = "WHERE tanggal_restok BETWEEN '$dari' AND '$sampai'";
}

// Data Penjualan
$penjualan = mysqli_query($mysqli, "SELECT * FROM penjualan $wherePenjualan ORDER BY tanggal_penjualan DESC");

// Data Restok
$restok = mysqli_query($mysqli, "SELECT * FROM restok $whereRestok ORDER BY tanggal_restok DESC");

// Data Produk Stok Minimum
$produk = mysqli_query($mysqli, "SELECT * FROM produk WHERE stok <= stok_minimum ORDER BY stok ASC");

// Cek stok rendah untuk notifikasi
$stok_rendah = false;
$produk_stok_rendah = [];
$query_stok = mysqli_query($mysqli, "SELECT * FROM produk WHERE stok <= stok_minimum ORDER BY stok ASC");
if (mysqli_num_rows($query_stok) > 0) {
    $stok_rendah = true;
    $counter = 0;
    while ($row = mysqli_fetch_assoc($query_stok)) {
        // Pastikan kolom 'nama_produk' tersedia dalam tabel
        $nama_produk = isset($row['nama_produk']) ? $row['nama_produk'] :
            (isset($row['nama']) ? $row['nama'] : 'Produk #' . $row['id_produk']);

        $produk_stok_rendah[] = $nama_produk . ' (' . $row['stok'] . ' ' . $row['satuan'] . ')';
        $counter++;
        if ($counter >= 5) {
            break; // Batasi maksimal 5 produk untuk notifikasi
        }
    }
}

// Hitung jumlah total produk dengan stok rendah untuk badge notifikasi
$total_produk_stok_rendah = mysqli_num_rows($query_stok);

// Fungsi untuk Format Rupiah
function formatRupiah($angka)
{
    return "Rp" . number_format($angka, 0, ',', '.');
}

$title = "Laporan";
include '../includes/header.php';
?>

<body class="bg-gray-100">
    <?php include '../includes/navbar.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-5" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="../../gudang/dashboard/index.php"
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
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Laporan</span>
                    </div>
                </li>
            </ol>
        </nav>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Laporan</h1>
            <a href="../dashboard/index.php"
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>

        <!-- Form Filter Tanggal -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Filter Periode Laporan</h2>
            <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <!-- Input Dari Tanggal -->
                <div class="md:col-span-3">
                    <label for="dari" class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                    <div class="relative">
                        <input type="date" id="dari" name="dari" value="<?= $_GET['dari'] ?? '' ?>" required
                            class="w-full px-4 py-2 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    </div>
                </div>

                <!-- Input Sampai Tanggal -->
                <div class="md:col-span-3">
                    <label for="sampai" class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                    <div class="relative">
                        <input type="date" id="sampai" name="sampai" value="<?= $_GET['sampai'] ?? '' ?>" required
                            class="w-full px-4 py-2 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="md:col-span-6 flex space-x-3">
                    <button type="submit"
                        class="flex-1 md:flex-none px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg flex items-center justify-center space-x-2 transition-colors">
                        <i class="fas fa-search"></i>
                        <span>Tampilkan</span>
                    </button>
                    <a href="index.php"
                        class="flex-1 md:flex-none px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg flex items-center justify-center space-x-2 transition-colors">
                        <i class="fas fa-redo"></i>
                        <span>Reset</span>
                    </a>
                </div>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <?php
            $totalHarga = $totalModal = $totalUntung = $totalPengeluaran = 0;

            // Hitung total untuk penjualan
            mysqli_data_seek($penjualan, 0);
            while ($row = mysqli_fetch_assoc($penjualan)) {
                $totalHarga += $row['total_harga'];
                $totalModal += $row['total_modal'];
                $totalUntung += $row['keuntungan'];
            }

            // Hitung total untuk restok
            mysqli_data_seek($restok, 0);
            while ($row = mysqli_fetch_assoc($restok)) {
                $totalPengeluaran += $row['total_pengeluaran'];
            }

            // Reset pointer untuk penggunaan selanjutnya
            mysqli_data_seek($penjualan, 0);
            mysqli_data_seek($restok, 0);
            ?>

            <!-- Total Pendapatan -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-money-bill-wave text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Pendapatan</p>
                        <p class="text-xl font-semibold"><?= formatRupiah($totalHarga) ?></p>
                    </div>
                </div>
            </div>

            <!-- Total Keuntungan -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Keuntungan</p>
                        <p class="text-xl font-semibold"><?= formatRupiah($totalUntung) ?></p>
                    </div>
                </div>
            </div>

            <!-- Total Pengeluaran -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 text-red-600">
                        <i class="fas fa-shopping-cart text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Pengeluaran</p>
                        <p class="text-xl font-semibold"><?= formatRupiah($totalPengeluaran) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Penjualan -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                <h2 class="text-black font-semibold">Laporan Penjualan</h2>
                <button onclick="printTable('penjualan-table')"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-md flex items-center text-sm">
                    <i class="fas fa-print mr-2"></i> Cetak
                </button>
            </div>
            <div class="p-6 overflow-x-auto">
                <table id="penjualan-table" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Harga</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Modal</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Keuntungan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($row = mysqli_fetch_assoc($penjualan)): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['tanggal_penjualan']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= formatRupiah($row['total_harga']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= formatRupiah($row['total_modal']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">
                                    <?= formatRupiah($row['keuntungan']); ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-900">
                                <?= formatRupiah($totalHarga); ?>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-900">
                                <?= formatRupiah($totalModal); ?>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-green-600">
                                <?= formatRupiah($totalUntung); ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Laporan Restok -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                <h2 class="text-black font-semibold">Laporan Restok</h2>
                <button onclick="printTable('restok-table')"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-md flex items-center text-sm">
                    <i class="fas fa-print mr-2"></i> Cetak
                </button>
            </div>
            <div class="p-6 overflow-x-auto">
                <table id="restok-table" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Supplier</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal Restok</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Pengeluaran</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($row = mysqli_fetch_assoc($restok)): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['nama_supplier']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['tanggal_restok']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">
                                    <?= formatRupiah($row['total_pengeluaran']); ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <th colspan="2"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-red-600">
                                <?= formatRupiah($totalPengeluaran); ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Laporan Stok Minimum -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                <h2 class="text-black font-semibold">Produk dengan Stok Minimum</h2>
                <button onclick="printTable('stok-minimum-table')"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-md flex items-center text-sm">
                    <i class="fas fa-print mr-2"></i> Cetak
                </button>
            </div>
            <div class="p-6 overflow-x-auto">
                <table id="stok-minimum-table" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Produk</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Stok Sekarang</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Stok Minimum</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Satuan</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php mysqli_data_seek($produk, 0); ?>
                        <?php while ($row = mysqli_fetch_assoc($produk)): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['nama']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['stok']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['stok_minimum']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($row['satuan']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($row['stok'] <= 0): ?>
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Habis</span>
                                    <?php elseif ($row['stok'] <= $row['stok_minimum'] / 2): ?>
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Kritis</span>
                                    <?php else: ?>
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Perlu
                                            Restok</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Script untuk mencetak tabel -->
    <script>
        function printTable(tableId) {
            const printContents = document.getElementById(tableId).outerHTML;
            const originalContents = document.body.innerHTML;

            document.body.innerHTML = `
                <html>
                <head>
                    <title>Cetak Laporan</title>
                    <style>
                        table { border-collapse: collapse; width: 100%; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        tr:nth-child(even) { background-color: #f9f9f9; }
                        @media print {
                            body { font-family: Arial, sans-serif; }
                            h1 { text-align: center; margin-bottom: 20px; }
                        }
                    </style>
                </head>
                <body>
                    <h1>Laporan PT. DevTetraCrew</h1>
                    ${printContents}
                </body>
                </html>
            `;

            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>

    <?php include '../includes/footer.php'; ?>
</body>

</html>