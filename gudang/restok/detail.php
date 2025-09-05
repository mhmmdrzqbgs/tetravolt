<?php
include '../../config/session.php';
include '../../config/koneksi.php';

// Cek peran
if ($_SESSION['peran'] != 'gudang') {
    header('Location: ../index.php');
    exit;
}

// Ambil ID restok
$id_restok = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Ambil data restok
$query_restok = mysqli_query($mysqli, "
    SELECT r.*, p.nama AS nama_pengguna
    FROM restok r
    JOIN pengguna p ON r.id_pengguna = p.id_pengguna
    WHERE r.id_restok = $id_restok
");
$restok = mysqli_fetch_assoc($query_restok);

if (!$restok) {
    $_SESSION['error'] = "Data restok tidak ditemukan";
    header('Location: index.php');
    exit;
}

// Ambil detail produk yang direstok
$detail = mysqli_query($mysqli, "
    SELECT dr.*, pr.nama AS nama_produk, pr.satuan
    FROM detail_restok dr
    JOIN produk pr ON dr.id_produk = pr.id_produk
    WHERE dr.id_restok = $id_restok
");

// Cek stok rendah 
$stok_rendah = false;
$produk_stok_rendah = [];
$query_stok = mysqli_query($mysqli, "SELECT * FROM produk WHERE stok <= stok_minimum ORDER BY stok ASC");
if (mysqli_num_rows($query_stok) > 0) {
    $stok_rendah = true;
    $counter = 0;
    while ($row = mysqli_fetch_assoc($query_stok)) {
        // Pastikan kolom 'nama' tersedia dalam tabel
        $nama_produk = isset($row['nama']) ? $row['nama'] : 'Produk #' . $row['id_produk'];

        $produk_stok_rendah[] = $nama_produk . ' (' . $row['stok'] . ' ' . $row['satuan'] . ')';
        $counter++;
        if ($counter >= 5) {
            break; // Batasi maksimal 5 produk untuk notifikasi
        }
    }
}

// Hitung jumlah total produk dengan stok rendah untuk badge notifikasi
$total_produk_stok_rendah = mysqli_num_rows($query_stok);

$page_title = "Detail Restok";
include '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Restok - Sistem Inventaris</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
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
                        <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                        </svg>
                        <a href="index.php" class="ml-1 text-sm font-medium hover:text-blue-600 text-gray-500 md:ml-2">Data Restok</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Detail Restok #<?= $id_restok ?></span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header dengan tombol aksi -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Detail Restok #<?= $id_restok ?></h1>
            <div>
                <a href="index.php"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium rounded-md">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
                <a href="../../cetak/print.php?id=<?= $id_restok ?>" target="_blank"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md ml-2">
                    <i class="fas fa-print mr-2"></i> Cetak
                </a>
            </div>
        </div>

        <?php if ($stok_rendah): ?>
            <!-- Notifikasi stok rendah -->
            <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            <span class="font-medium">Peringatan:</span> Terdapat <?= $total_produk_stok_rendah ?> produk
                            dengan stok rendah.
                            <?php if (count($produk_stok_rendah) > 0): ?>
                                <span class="block mt-1">Produk: <?= implode(', ', $produk_stok_rendah) ?></span>
                            <?php endif; ?>
                            <a href="../produk/index.php"
                                class="font-medium underline text-yellow-700 hover:text-yellow-600">
                                Lihat semua
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Informasi utama restok -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h2 class="text-xl font-semibold text-gray-800">Informasi Restok</h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="mb-3">
                        <span class="font-medium text-gray-700">Supplier:</span>
                        <span class="ml-2"><?= htmlspecialchars($restok['nama_supplier']); ?></span>
                    </p>
                    <p class="mb-3">
                        <span class="font-medium text-gray-700">Tanggal Restok:</span>
                        <span class="ml-2"><?= date('d F Y, H:i', strtotime($restok['tanggal_restok'])); ?></span>
                    </p>
                </div>
                <div>
                    <p class="mb-3">
                        <span class="font-medium text-gray-700">Total Pengeluaran:</span>
                        <span class="ml-2 font-semibold text-blue-600">Rp
                            <?= number_format($restok['total_pengeluaran'], 0, ',', '.'); ?></span>
                    </p>
                    <p class="mb-3">
                        <span class="font-medium text-gray-700">Admin:</span>
                        <span class="ml-2"><?= htmlspecialchars($restok['nama_pengguna']); ?></span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Daftar produk -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Produk yang Direstok</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                No</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Produk</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Jumlah</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Harga Beli per Unit</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $no = 1;
                        $total = 0; ?>
                        <?php while ($row = mysqli_fetch_assoc($detail)): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $no++; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?= htmlspecialchars($row['nama_produk']); ?>
                                    <span class="text-gray-500">(<?= htmlspecialchars($row['satuan']); ?>)</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $row['jumlah']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp
                                    <?= number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">Rp
                                    <?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php $total += $row['subtotal']; ?>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50">
                            <th colspan="4" class="px-6 py-3 text-right text-sm font-medium text-gray-900">Total
                                Pengeluaran:</th>
                            <th class="px-6 py-3 text-sm font-bold text-blue-600">Rp
                                <?= number_format($total, 0, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Script untuk interaktivitas -->
    <script>
        // Fungsi untuk fade out notifikasi setelah beberapa detik
        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(function () {
                const alerts = document.querySelectorAll('.alert-auto-close');
                alerts.forEach(function (alert) {
                    alert.style.opacity = '0';
                    setTimeout(function () {
                        alert.style.display = 'none';
                    }, 500);
                });
            }, 3000);
        });
    </script>
</body>
</html>