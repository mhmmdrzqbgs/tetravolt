<?php
include '../../config/session.php';
include '../../config/koneksi.php';

// Cek peran pengguna
if ($_SESSION['peran'] != 'gudang') {
    header('Location: ../index.php');
    exit;
}

// Ambil ID produk dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Validasi ID produk
if (!is_numeric($id) || $id <= 0) {
    header('Location: index.php?pesan=id_tidak_valid');
    exit;
}

// Ambil data produk berdasarkan ID
$produk = mysqli_query($mysqli, "SELECT * FROM produk WHERE id_produk = '" . mysqli_real_escape_string($mysqli, $id) . "'");

// Cek apakah produk ditemukan
if (mysqli_num_rows($produk) == 0) {
    header('Location: index.php?pesan=produk_tidak_ditemukan');
    exit;
}

$data = mysqli_fetch_assoc($produk);

// Ambil data kategori untuk dropdown
$kategori = mysqli_query($mysqli, "SELECT * FROM kategori ORDER BY nama ASC");

// Proses form update
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($mysqli, $_POST['nama']);
    $id_kategori = mysqli_real_escape_string($mysqli, $_POST['id_kategori']);
    $harga_jual = mysqli_real_escape_string($mysqli, $_POST['harga_jual']);
    $harga_beli = mysqli_real_escape_string($mysqli, $_POST['harga_beli']);
    $stok = mysqli_real_escape_string($mysqli, $_POST['stok']);
    $stok_minimum = mysqli_real_escape_string($mysqli, $_POST['stok_minimum']);
    $satuan = mysqli_real_escape_string($mysqli, $_POST['satuan']);

    $query = mysqli_query($mysqli, "UPDATE produk SET 
                                    nama = '$nama',
                                    id_kategori = '$id_kategori',
                                    harga_jual = '$harga_jual',
                                    harga_beli = '$harga_beli',
                                    stok = '$stok',
                                    stok_minimum = '$stok_minimum',
                                    satuan = '$satuan'
                                    WHERE id_produk = '$id'");

    if ($query) {
        // Jika berhasil update, redirect ke halaman index dengan pesan sukses
        header('Location: index.php?pesan=sukses_edit');
        exit;
    }
    // Jika gagal, akan menampilkan pesan error di halaman
}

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

// Format angka ke mata uang Rupiah
function formatRupiah($angka)
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

$pageTitle = "Edit Produk";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-6">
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
                <li class="inline-flex items-center">
                    <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                    <a href="index.php"
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        Daftar Produk
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Edit Produk</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Judul Halaman -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Edit Produk</h1>
            <a href="index.php"
                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium bg-gray-500 hover:bg-gray-600 text-white border border-gray-300 rounded-md focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>

        <!-- Alert Error -->
        <?php if (isset($_POST['update']) && !isset($query)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
                <p class="font-bold">Gagal!</p>
                <p>Terjadi kesalahan saat mengupdate produk. Silakan coba lagi.</p>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <form method="post" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Produk -->
                    <div>
                        <label for="nama" class="block text-gray-700 font-medium mb-2">Nama Produk</label>
                        <input type="text" name="nama" id="nama"
                            class="bg-white w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            value="<?= htmlspecialchars($data['nama']); ?>" required>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="id_kategori" class="block text-gray-700 font-medium mb-2">Kategori</label>
                        <select name="id_kategori" id="id_kategori"
                            class="bg-white w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            required>
                            <?php while ($kat = mysqli_fetch_assoc($kategori)): ?>
                                <option value="<?= $kat['id_kategori']; ?>" <?= $kat['id_kategori'] == $data['id_kategori'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($kat['nama']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Harga Jual -->
                    <div>
                        <label for="harga_jual" class="block text-gray-700 font-medium mb-2">Harga Jual</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <span class="text-gray-500">Rp</span>
                            </div>
                            <input type="number" name="harga_jual" id="harga_jual"
                                class="bg-white w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                value="<?= $data['harga_jual']; ?>" required>
                        </div>
                    </div>

                    <!-- Harga Beli -->
                    <div>
                        <label for="harga_beli" class="block text-gray-700 font-medium mb-2">Harga Beli</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <span class="text-gray-500">Rp</span>
                            </div>
                            <input type="number" name="harga_beli" id="harga_beli"
                                class="bg-white w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                value="<?= $data['harga_beli']; ?>" required>
                        </div>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="stok" class="block text-gray-700 font-medium mb-2">Stok Saat Ini</label>
                        <input type="number" name="stok" id="stok"
                            class="bg-white w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            value="<?= $data['stok']; ?>" required>
                    </div>

                    <!-- Stok Minimum -->
                    <div>
                        <label for="stok_minimum" class="block text-gray-700 font-medium mb-2">Stok Minimum</label>
                        <input type="number" name="stok_minimum" id="stok_minimum"
                            class="bg-white w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            value="<?= $data['stok_minimum']; ?>" required>
                    </div>

                    <!-- Satuan -->
                    <div>
                        <label for="satuan" class="block text-gray-700 font-medium mb-2">Satuan</label>
                        <input type="text" name="satuan" id="satuan"
                            class="bg-white w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            value="<?= htmlspecialchars($data['satuan']); ?>" placeholder="pcs, box, kg, dll" required>
                    </div>
                </div>

                <!-- Profit Calculation -->
                <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <h3 class="text-blue-800 font-medium mb-2">Informasi Profitabilitas</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <span class="block text-gray-600">Harga Beli:</span>
                            <span class="font-medium"
                                id="display-harga-beli"><?= formatRupiah($data['harga_beli']); ?></span>
                        </div>
                        <div>
                            <span class="block text-gray-600">Harga Jual:</span>
                            <span class="font-medium"
                                id="display-harga-jual"><?= formatRupiah($data['harga_jual']); ?></span>
                        </div>
                        <div>
                            <span class="block text-gray-600">Profit per unit:</span>
                            <span
                                class="font-medium <?= ($data['harga_jual'] - $data['harga_beli'] > 0) ? 'text-green-600' : 'text-red-600'; ?>"
                                id="display-profit">
                                <?= formatRupiah($data['harga_jual'] - $data['harga_beli']); ?>
                                (<?= round((($data['harga_jual'] - $data['harga_beli']) / $data['harga_beli']) * 100, 1); ?>%)
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Action -->
                <div class="flex justify-end space-x-2 pt-4">
                    <a href="index.php"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium bg-gray-500 hover:bg-gray-600 text-white border border-gray-300 rounded-md focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Batal
                    </a>
                    <button type="submit" name="update"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- JavaScript untuk kalkulasi profit realtime -->
    <script>
        // Format number to Rupiah
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(angka);
        }

        // Hitung profit saat nilai berubah
        function hitungProfit() {
            const hargaBeli = parseFloat(document.getElementById('harga_beli').value) || 0;
            const hargaJual = parseFloat(document.getElementById('harga_jual').value) || 0;
            const profit = hargaJual - hargaBeli;
            const persentase = hargaBeli > 0 ? (profit / hargaBeli) * 100 : 0;

            document.getElementById('display-harga-beli').textContent = formatRupiah(hargaBeli);
            document.getElementById('display-harga-jual').textContent = formatRupiah(hargaJual);

            const displayProfit = document.getElementById('display-profit');
            displayProfit.textContent = `${formatRupiah(profit)} (${persentase.toFixed(1)}%)`;

            if (profit > 0) {
                displayProfit.className = 'font-medium text-green-600';
            } else if (profit < 0) {
                displayProfit.className = 'font-medium text-red-600';
            } else {
                displayProfit.className = 'font-medium text-gray-600';
            }
        }

        // Event listeners
        document.getElementById('harga_beli').addEventListener('input', hitungProfit);
        document.getElementById('harga_jual').addEventListener('input', hitungProfit);

        // Initialize calculation on page load
        document.addEventListener('DOMContentLoaded', hitungProfit);
    </script>
</body>

</html>