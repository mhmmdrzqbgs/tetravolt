<?php
include '../config/session.php';
include '../config/koneksi.php';

// Cek peran
if (!isset($_SESSION['peran']) || ($_SESSION['peran'] != 'admin' && $_SESSION['peran'] != 'gudang')) {
    $_SESSION['pesan'] = [
        'tipe' => 'danger',
        'isi' => 'Anda tidak memiliki hak akses ke halaman ini!'
    ];
    header('Location: ../index.php');
    exit;
}

// Set header untuk download file Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="Laporan_Restok_' . date('Y-m-d') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');

// Filter tanggal jika diberikan
$where_clause = "";
if (isset($_GET['dari_tanggal']) && isset($_GET['sampai_tanggal'])) {
    $dari_tanggal = mysqli_real_escape_string($mysqli, $_GET['dari_tanggal']);
    $sampai_tanggal = mysqli_real_escape_string($mysqli, $_GET['sampai_tanggal']);
    
    if (!empty($dari_tanggal) && !empty($sampai_tanggal)) {
        $where_clause = "WHERE r.tanggal_restok BETWEEN '$dari_tanggal 00:00:00' AND '$sampai_tanggal 23:59:59'";
    }
}

// Ambil data restok
$query_restok = "
    SELECT r.*, p.nama AS nama_pengguna, GROUP_CONCAT(
        CONCAT(
            '[', dr.id_produk, '] ', 
            pr.nama, ' x ', 
            dr.jumlah, ' = Rp ', 
            FORMAT(dr.harga_beli * dr.jumlah, 0)
        ) SEPARATOR ', '
    ) as detail_produk
    FROM restok r
    JOIN pengguna p ON r.id_pengguna = p.id_pengguna
    JOIN detail_restok dr ON r.id_restok = dr.id_restok
    JOIN produk pr ON dr.id_produk = pr.id_produk
    $where_clause
    GROUP BY r.id_restok
    ORDER BY r.tanggal_restok DESC";

$restok = mysqli_query($mysqli, $query_restok);

// Hitung total pengeluaran untuk semua data yang ditampilkan
$query_total = "SELECT SUM(total_pengeluaran) as grand_total FROM restok $where_clause";
$result_total = mysqli_query($mysqli, $query_total);
$grand_total = mysqli_fetch_assoc($result_total)['grand_total'] ?? 0;

// Ambil informasi untuk header
$nama_toko = "PT. DevTetraCrew";
$alamat_toko = "Jl. Elektronika No. 123, Kota Kudus Jawa Tengah";
$telepon_toko = "Telp: 0812-3456-7890";

// Judul laporan
$judul_laporan = "LAPORAN DATA RESTOK BARANG";
$periode = "";

if (isset($_GET['dari_tanggal']) && isset($_GET['sampai_tanggal']) && !empty($_GET['dari_tanggal']) && !empty($_GET['sampai_tanggal'])) {
    $dari_tgl = date('d/m/Y', strtotime($_GET['dari_tanggal']));
    $sampai_tgl = date('d/m/Y', strtotime($_GET['sampai_tanggal']));
    $periode = "Periode: $dari_tgl s/d $sampai_tgl";
} else {
    $periode = "Periode: Semua Data";
}

// Output Excel
echo '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Restok</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
        }
        th {
            background-color: #f2f2f2;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .title {
            font-size: 16pt;
            font-weight: bold;
        }
        .subtitle {
            font-size: 12pt;
        }
        .periode {
            font-size: 11pt;
            margin-bottom: 15px;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
        }
        .left-align {
            text-align: left;
        }
        .center-align {
            text-align: center;
        }
        .right-align {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">' . $nama_toko . '</div>
        <div class="subtitle">' . $alamat_toko . '</div>
        <div class="subtitle">' . $telepon_toko . '</div>
        <hr>
        <div class="title">' . $judul_laporan . '</div>
        <div class="periode">' . $periode . '</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>ID Restok</th>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th>Detail Produk</th>
                <th>Admin</th>
                <th>Total Pengeluaran</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
$total_pengeluaran = 0;

if (mysqli_num_rows($restok) > 0) {
    while ($row = mysqli_fetch_assoc($restok)) {
        $total_pengeluaran += $row['total_pengeluaran'];
        
        echo '
            <tr>
                <td class="center-align">' . $no++ . '</td>
                <td class="center-align">RST-' . sprintf('%04d', $row['id_restok']) . '</td>
                <td>' . date('d/m/Y H:i', strtotime($row['tanggal_restok'])) . '</td>
                <td>' . htmlspecialchars($row['nama_supplier']) . '</td>
                <td>' . htmlspecialchars($row['detail_produk']) . '</td>
                <td>' . htmlspecialchars($row['nama_pengguna']) . '</td>
                <td class="right-align">Rp ' . number_format($row['total_pengeluaran'], 0, ',', '.') . '</td>
            </tr>';
    }
} else {
    echo '
            <tr>
                <td colspan="7" class="center-align">Tidak ada data restok yang ditemukan</td>
            </tr>';
}

echo '
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="right-align">TOTAL PENGELUARAN:</th>
                <th class="right-align">Rp ' . number_format($grand_total, 0, ',', '.') . '</th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: ' . date('d/m/Y H:i:s') . '</p>
        <p>Oleh: ' . htmlspecialchars($_SESSION['nama']) . '</p>
    </div>
</body>
</html>';
?>