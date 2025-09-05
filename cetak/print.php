<?php
include '../config/session.php';
include '../config/koneksi.php';

// Cek peran (admin atau pengguna biasa)
if (!isset($_SESSION['peran'])) {
    header('Location: ../login.php');
    exit;
}

// Ambil ID restok dari parameter URL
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
    echo "Data restok tidak ditemukan";
    exit;
}

// Ambil detail produk yang direstok
$detail = mysqli_query($mysqli, "
    SELECT dr.*, pr.nama AS nama_produk, pr.satuan
    FROM detail_restok dr
    JOIN produk pr ON dr.id_produk = pr.id_produk
    WHERE dr.id_restok = $id_restok
");

// Format tanggal ke format Indonesia
function tanggalIndonesia($tanggal) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $split = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

// Format waktu
function waktuIndonesia($tanggal) {
    return date('H:i', strtotime($tanggal));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Detail Restok #<?= $id_restok ?> - TetraVolt</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            .print-only {
                display: block !important;
            }
            .no-print {
                display: none !important;
            }
        }
        
        /* Gaya tambahan untuk print preview */
        body {
            background-color: #f3f4f6;
        }
        .print-container {
            background-color: white;
        }
        @media screen {
            .print-container {
                max-width: 210mm;
                min-height: 297mm;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            }
        }
    </style>
</head>
<body class="font-sans">
    <div class="print-container mx-auto my-8 p-8">
        <!-- Header Laporan -->
        <div class="text-center border-b-2 border-gray-800 pb-4 mb-6">
            <h1 class="text-3xl font-bold">PT. DevTetraCrew</h1>
            <p class="text-sm text-gray-600">Jl. Elektronika No. 123, Kudus, Jawa Tengah</p>
            <p class="text-sm text-gray-600">Telp: (021) 123-4567 | Email: support@tetravolt.com</p>
        </div>
        
        <!-- Judul Laporan -->
        <h2 class="text-2xl font-bold text-center mb-6">LAPORAN RESTOK BARANG</h2>

        <!-- Informasi Restok -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            <!-- Kolom Kiri -->
            <div>
                <div class="mb-2">
                    <span class="font-bold inline-block w-32">No. Restok</span>: 
                    <span><?= $id_restok ?></span>
                </div>
                <div class="mb-2">
                    <span class="font-bold inline-block w-32">Tanggal</span>: 
                    <span><?= tanggalIndonesia($restok['tanggal_restok']) ?></span>
                </div>
                <div class="mb-2">
                    <span class="font-bold inline-block w-32">Waktu</span>: 
                    <span><?= waktuIndonesia($restok['tanggal_restok']) ?> WIB</span>
                </div>
            </div>
            
            <!-- Kolom Kanan -->
            <div>
                <div class="mb-2">
                    <span class="font-bold inline-block w-32">Nama Supplier</span>: 
                    <span><?= htmlspecialchars($restok['nama_supplier']) ?></span>
                </div>
                <div class="mb-2">
                    <span class="font-bold inline-block w-32">Admin</span>: 
                    <span><?= htmlspecialchars($restok['nama_pengguna']) ?></span>
                </div>
            </div>
        </div>
        
        <!-- Tabel Data Produk -->
        <div class="overflow-x-auto mb-8">
            <table class="w-full border-collapse border border-gray-800">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-800 px-4 py-2 text-center w-12">No</th>
                        <th class="border border-gray-800 px-4 py-2 text-left">Nama Produk</th>
                        <th class="border border-gray-800 px-4 py-2 text-center">Satuan</th>
                        <th class="border border-gray-800 px-4 py-2 text-center">Jumlah</th>
                        <th class="border border-gray-800 px-4 py-2 text-right">Harga Beli</th>
                        <th class="border border-gray-800 px-4 py-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $total = 0;
                    while ($row = mysqli_fetch_assoc($detail)):
                        $total += $row['subtotal'];
                    ?>
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-800 px-4 py-2 text-center"><?= $no++ ?></td>
                        <td class="border border-gray-800 px-4 py-2"><?= htmlspecialchars($row['nama_produk']) ?></td>
                        <td class="border border-gray-800 px-4 py-2 text-center"><?= htmlspecialchars($row['satuan']) ?></td>
                        <td class="border border-gray-800 px-4 py-2 text-center"><?= $row['jumlah'] ?></td>
                        <td class="border border-gray-800 px-4 py-2 text-right">Rp <?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
                        <td class="border border-gray-800 px-4 py-2 text-right">Rp <?= number_format($row['subtotal'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr class="bg-gray-100 font-bold">
                        <td class="border border-gray-800 px-4 py-2 text-right" colspan="5">Total Pengeluaran</td>
                        <td class="border border-gray-800 px-4 py-2 text-right">Rp <?= number_format($total, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- Area Tanda Tangan -->
        <div class="grid grid-cols-3 gap-4 mt-12 mb-8">
            <div class="text-center">
                <p>Supplier</p>
                <div class="mt-16 pt-1 border-t border-gray-800">
                    <p><?= htmlspecialchars($restok['nama_supplier']) ?></p>
                </div>
            </div>
            
            <div class="text-center">
            </div>

            <div class="text-center">
                <p>Admin</p>
                <div class="mt-16 pt-1 border-t border-gray-800">
                    <p><?= htmlspecialchars($restok['nama_pengguna']) ?></p>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center text-sm text-gray-600 mt-12">
            <p>Dokumen ini dicetak pada: <?= tanggalIndonesia(date('Y-m-d')) ?>, <?= date('H:i') ?> WIB</p>
            <p>Dokumen ini sah tanpa tanda tangan dan stempel.</p>
        </div>
    </div>
    
    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 800);
        };
    </script>
</body>
</html>