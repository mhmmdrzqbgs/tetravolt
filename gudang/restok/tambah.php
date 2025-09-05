<?php
include '../../config/session.php';
include '../../config/koneksi.php';

// Cek peran
if ($_SESSION['peran'] != 'gudang') {
    header('Location: ../index.php');
    exit;
}

// Ambil semua produk
$produk = mysqli_query($mysqli, "SELECT * FROM produk ORDER BY nama ASC");
$data_produk = [];
while ($row = mysqli_fetch_assoc($produk)) {
    $data_produk[] = $row;
}

// Cek stok rendah 
$stok_rendah = false;
$produk_stok_rendah = [];
$query_stok = mysqli_query($mysqli, "SELECT * FROM produk WHERE stok <= stok_minimum ORDER BY stok ASC");
if (mysqli_num_rows($query_stok) > 0) {
    $stok_rendah = true;
    $counter = 0;
    while ($row = mysqli_fetch_assoc($query_stok)) {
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

include '../includes/header.php';
include '../includes/navbar.php';
?>

<body class="bg-gray-50">

    <!-- Main Content -->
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
                        <a href="index.php"
                            class="ml-1 text-sm font-medium hover:text-blue-600 text-gray-500 md:ml-2">Data Restok</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Tambah Data</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Card Header -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-800">Tambah Data Restok</h1>
                    <a href="../restok/index.php"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white-700 bg-gray-500 hover:bg-gray-600 text-white border border-gray-300 rounded-md focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-6">
                <!-- Notifikasi Stok Rendah -->
                <?php if ($stok_rendah): ?>
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="font-medium text-yellow-800">Peringatan Stok Rendah!</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <p>Beberapa produk memiliki stok di bawah batas minimum:</p>
                                    <ul class="list-disc list-inside mt-1">
                                        <?php foreach ($produk_stok_rendah as $produk): ?>
                                            <li><?php echo $produk; ?></li>
                                        <?php endforeach; ?>
                                        <?php if ($total_produk_stok_rendah > 5): ?>
                                            <li>dan <?php echo ($total_produk_stok_rendah - 5); ?> produk lainnya...</li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Form Restok -->
                <form action="proses_tambah.php" method="POST" id="formRestok" class="space-y-6">
                    <!-- Informasi Supplier -->
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-700 mb-4">Informasi Supplier</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="nama_supplier" class="block text-sm font-medium text-gray-700 mb-1">Nama
                                    Supplier <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_supplier" id="nama_supplier"
                                    class="bg-white w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>
                                <div class="invalid-feedback text-red-500 text-sm mt-1">
                                    Nama supplier harus diisi
                                </div>
                            </div>
                            <div>
                                <label for="tanggal_restok" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                                    Restok</label>
                                <input type="date" name="tanggal_restok" id="tanggal_restok"
                                    class="bg-white w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Detail Produk -->
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold text-gray-700">Detail Produk</h2>
                            <button type="button" id="btnTambahProduk"
                                class="bg-green-500 hover:bg-green-600 text-white py-1 px-3 rounded-lg text-sm transition duration-200 flex items-center">
                                <i class="fas fa-plus mr-1"></i> Tambah Produk
                            </button>
                        </div>

                        <div id="produk-container">
                            <div class="produk-row bg-white p-3 rounded-md shadow-sm mb-3">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                                    <div class="md:col-span-5">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Produk <span
                                                class="text-red-500">*</span></label>
                                        <select name="id_produk[]"
                                            class="bg-white select-produk w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            required>
                                            <option value="">-- Pilih Produk --</option>
                                            <?php foreach ($data_produk as $item): ?>
                                                <option value="<?php echo $item['id_produk']; ?>">
                                                    <?php echo htmlspecialchars($item['nama']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah <span
                                                class="text-red-500">*</span></label>
                                        <input type="number" name="jumlah[]"
                                            class="bg-white w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            min="1" placeholder="0" required>
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga Beli (Rp)
                                            <span class="text-red-500">*</span></label>
                                        <input type="number" name="harga_beli[]"
                                            class="bg-white harga-beli w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            min="0" step="100" placeholder="0" required>
                                    </div>
                                    <div class="md:col-span-1 flex items-end justify-center">
                                        <button type="button"
                                            class="btn-hapus-produk text-red-500 hover:text-red-700 focus:outline-none mt-6 disabled:opacity-50 disabled:cursor-not-allowed"
                                            disabled>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Belanja -->
                        <div class="bg-gray-100 p-3 rounded-md mt-4">
                            <div class="flex justify-end items-center">
                                <span class="font-semibold text-gray-700 mr-4">Total Restok:</span>
                                <span id="total-belanja" class="text-lg font-bold text-blue-600">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="flex justify-end gap-3">
                        <a href="../restok/index.php"
                            class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white-700 bg-gray-500 hover:bg-gray-600 text-white border border-gray-300 rounded-md focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-save mr-2"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        // Format rupiah
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(angka);
        }

        // Hitung total belanja
        function hitungTotal() {
            let total = 0;
            const hargaInputs = document.querySelectorAll('.harga-beli');
            const jumlahInputs = document.querySelectorAll('input[name="jumlah[]"]');

            for (let i = 0; i < hargaInputs.length; i++) {
                const harga = parseFloat(hargaInputs[i].value) || 0;
                const jumlah = parseFloat(jumlahInputs[i].value) || 0;
                total += (harga * jumlah);
            }

            document.getElementById('total-belanja').textContent = formatRupiah(total);
        }

        // Tambah baris produk
        document.getElementById('btnTambahProduk').addEventListener('click', function() {
            const container = document.getElementById('produk-container');
            const rowCount = container.querySelectorAll('.produk-row').length;

            // Clone template baris pertama
            const template = container.querySelector('.produk-row').cloneNode(true);

            // Reset nilai input pada baris baru
            template.querySelectorAll('input').forEach(input => {
                input.value = '';
            });
            template.querySelector('select').selectedIndex = 0;

            // Aktifkan tombol hapus
            const btnHapus = template.querySelector('.btn-hapus-produk');
            btnHapus.disabled = false;
            btnHapus.addEventListener('click', function() {
                template.remove();
                hitungTotal();
                // Jika tinggal satu baris, nonaktifkan tombol hapus
                const rows = container.querySelectorAll('.produk-row');
                if (rows.length === 1) {
                    rows[0].querySelector('.btn-hapus-produk').disabled = true;
                }
            });

            container.appendChild(template);

            // Setup event untuk hitung total
            template.querySelectorAll('.harga-beli, input[name="jumlah[]"]').forEach(input => {
                input.addEventListener('input', hitungTotal);
            });
        });

        // Setup event listener untuk hitung total pada form awal
        document.querySelectorAll('.harga-beli, input[name="jumlah[]"]').forEach(input => {
            input.addEventListener('input', hitungTotal);
        });

        // Form validation
        document.getElementById('formRestok').addEventListener('submit', function(e) {
            const namaSupplier = document.getElementById('nama_supplier').value.trim();
            if (!namaSupplier) {
                e.preventDefault();
                document.getElementById('nama_supplier').focus();
                return false;
            }

            const produkSelected = document.querySelectorAll('select[name="id_produk[]"]');
            const jumlahInputs = document.querySelectorAll('input[name="jumlah[]"]');
            const hargaInputs = document.querySelectorAll('input[name="harga_beli[]"]');

            let valid = true;

            produkSelected.forEach((select, index) => {
                if (!select.value) {
                    e.preventDefault();
                    select.focus();
                    valid = false;
                }

                const jumlah = parseFloat(jumlahInputs[index].value);
                if (isNaN(jumlah) || jumlah <= 0) {
                    e.preventDefault();
                    jumlahInputs[index].focus();
                    valid = false;
                }

                const harga = parseFloat(hargaInputs[index].value);
                if (isNaN(harga) || harga <= 0) {
                    e.preventDefault();
                    hargaInputs[index].focus();
                    valid = false;
                }
            });

            return valid;
        });
    </script>
</body>

</html>