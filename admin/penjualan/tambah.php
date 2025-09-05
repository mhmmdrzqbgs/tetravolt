<?php
include '../../config/session.php';
include '../../config/koneksi.php';

// Cek role admin
if ($_SESSION['peran'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

// Ambil semua produk
$produk = $mysqli->query("SELECT * FROM produk ORDER BY nama ASC");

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

include '../includes/header.php';
include '../includes/navbar.php';
?>

<!-- Tambahkan CDN Tailwind CSS -->
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<!-- Tambahkan Font Awesome untuk ikon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- SweetAlert2 untuk konfirmasi dan notifikasi -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<body>
<div class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-6">
        <!-- Breadcrumb -->
        <nav class="flex mb-5" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="../dashboard/index.php"
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-2"></i>
                        Beranda
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="index.php" class="text-sm font-medium text-gray-700 hover:text-blue-600">Penjualan</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="text-sm font-medium text-gray-500">Tambah Penjualan</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Notifikasi Stok Rendah -->
        <?php if ($stok_rendah): ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 rounded shadow-md" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-bold">Peringatan Stok Rendah</p>
                        <p>Beberapa produk memiliki stok di bawah batas minimum:</p>
                        <ul class="mt-1 list-disc list-inside">
                            <?php foreach ($produk_stok_rendah as $item): ?>
                                <li><?= $item ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if ($total_produk_stok_rendah > 5): ?>
                            <p class="mt-1 italic">...dan <?= $total_produk_stok_rendah - 5 ?> produk lainnya</p>
                        <?php endif; ?>
                        <a href="../produk/index.php" class="text-sm text-blue-600 hover:underline mt-2 inline-block">Lihat
                            semua produk dengan stok rendah</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Card Form Penjualan -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 text-white px-6 py-4">
                <h1 class="text-xl font-semibold">Tambah Penjualan Baru</h1>
            </div>

            <div class="p-6">
                <form id="formPenjualan" action="simpan.php" method="POST">
                    <!-- Informasi Penjualan -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                                Penjualan</label>
                            <input type="date" id="tanggal" name="tanggal" value="<?= date('Y-m-d') ?>"
                                class="bg-white border mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- Tabel Produk -->
                    <div class="mb-6">
                        <h2 class="text-lg font-medium text-gray-800 mb-3">Detail Produk</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200" id="produk-table">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Produk</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Harga Jual (Rp)</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Jumlah</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Subtotal (Rp)</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="produk-body" class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4">
                                            <select name="produk[]"
                                                class="bg-white mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                required>
                                                <option value="">- Pilih Produk -</option>
                                                <?php
                                                // Reset pointer produk
                                                $produk->data_seek(0);
                                                while ($row = $produk->fetch_assoc()) { ?>
                                                    <option value="<?= $row['id_produk']; ?>"
                                                        data-harga="<?= $row['harga_jual']; ?>"
                                                        data-hargabeli="<?= $row['harga_beli']; ?>"
                                                        data-stok="<?= $row['stok']; ?>"
                                                        data-satuan="<?= $row['satuan']; ?>">
                                                        <?= $row['nama']; ?> (Stok: <?= $row['stok']; ?>
                                                        <?= $row['satuan']; ?>)
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="number" name="harga_jual[]"
                                                class="bg-white border mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                readonly>
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="number" name="jumlah[]" min="1"
                                                class="bg-white border mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 jumlah"
                                                required>
                                            <small class="text-gray-500 stok-info"></small>
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="number" name="subtotal[]"
                                                class="bg-white border mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 subtotal"
                                                readonly>
                                        </td>
                                        <td class="px-6 py-4">
                                            <button type="button" class="text-red-600 hover:text-red-900 remove-row">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gray-50">
                                        <td colspan="3" class="px-6 py-4 text-right font-medium">Total:</td>
                                        <td class="px-6 py-4">
                                            <input type="number" id="total" name="total"
                                                class="bg-white border mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 font-bold"
                                                readonly>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <button type="button"
                            class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                            id="add-row">
                            <i class="fas fa-plus mr-2"></i> Tambah Produk
                        </button>
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                        <a href="index.php"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-save mr-2"></i> Simpan Penjualan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Function untuk memformat angka sebagai mata uang
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    // Function untuk menghitung total
    function hitungTotal() {
        let total = 0;
        document.querySelectorAll('.subtotal').forEach(input => {
            total += parseInt(input.value || 0);
        });
        document.getElementById('total').value = total;
        return total;
    }

    // Event listener untuk perubahan produk dan jumlah
    document.addEventListener('input', function(e) {
        if (e.target.matches('select[name="produk[]"], input[name="jumlah[]"]')) {
            const row = e.target.closest('tr');
            const select = row.querySelector('select[name="produk[]"]');
            const option = select.options[select.selectedIndex];

            if (option.value) {
                const harga = option.dataset.harga || 0;
                const stokTersedia = option.dataset.stok || 0;
                const satuan = option.dataset.satuan || '';
                const jumlahInput = row.querySelector('input[name="jumlah[]"]');
                const jumlah = jumlahInput.value || 0;

                // Set max attribute sesuai stok tersedia
                jumlahInput.setAttribute('max', stokTersedia);

                // Tampilkan info stok
                const stokInfo = row.querySelector('.stok-info');
                stokInfo.textContent = `Stok tersedia: ${stokTersedia} ${satuan}`;

                // Validasi jumlah tidak melebihi stok
                if (parseInt(jumlah) > parseInt(stokTersedia)) {
                    jumlahInput.value = stokTersedia;
                    stokInfo.classList.add('text-red-600');
                    stokInfo.classList.remove('text-gray-500');
                } else {
                    stokInfo.classList.remove('text-red-600');
                    stokInfo.classList.add('text-gray-500');
                }

                // Update harga dan subtotal
                row.querySelector('input[name="harga_jual[]"]').value = harga;
                const subtotal = harga * jumlahInput.value;
                row.querySelector('input[name="subtotal[]"]').value = subtotal;

                // Hitung total keseluruhan
                hitungTotal();
            }
        }
    });

    // Tambah Baris Produk
    document.getElementById('add-row').addEventListener('click', function() {
        const tbody = document.getElementById('produk-body');
        const newRow = tbody.querySelector('tr').cloneNode(true);

        // Reset nilai input
        newRow.querySelectorAll('input').forEach(input => input.value = '');
        newRow.querySelector('select[name="produk[]"]').selectedIndex = 0;
        newRow.querySelector('.stok-info').textContent = '';

        tbody.appendChild(newRow);
    });

    // Hapus Baris Produk
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row') || e.target.closest('.remove-row')) {
            const row = e.target.closest('tr');
            if (document.querySelectorAll('#produk-body tr').length > 1) {
                row.remove();
                hitungTotal(); // Update total setelah menghapus baris
            } else {
                // Tampilkan notifikasi jika mencoba menghapus baris terakhir
                Swal.fire({
                    title: 'Info',
                    text: 'Setidaknya satu produk harus diisi',
                    icon: 'info',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#2563EB', // Warna biru
                    customClass: {
                        confirmButton: 'swal2-confirm-button'
                    }
                });
            }
        }
    });

    // Konfirmasi sebelum submit form
    document.getElementById('formPenjualan').addEventListener('submit', function(e) {
        e.preventDefault(); // Hentikan submit bawaan

        // Validasi form
        let valid = true;
        const produkSelects = document.querySelectorAll('select[name="produk[]"]');

        // Cek produk duplikat
        const selectedProducts = [];
        produkSelects.forEach(select => {
            if (select.value && selectedProducts.includes(select.value)) {
                valid = false;
                Swal.fire({
                    title: 'Kesalahan',
                    text: 'Terdapat produk duplikat. Silakan gabungkan jumlahnya dalam satu baris.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#2563EB',
                    customClass: {
                        confirmButton: 'swal2-confirm-button'
                    }
                });
                return;
            }
            if (select.value) {
                selectedProducts.push(select.value);
            }
        });

        if (!valid) return;

        // Hitung total akhir
        const total = hitungTotal();

        // Konfirmasi penjualan
        Swal.fire({
            title: 'Konfirmasi',
            text: `Total penjualan: Rp ${formatRupiah(total)}. Apakah Anda yakin ingin menyimpan penjualan ini?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563EB', // bg-blue-600
            cancelButtonColor: '#6B7280', // bg-gray-500
            confirmButtonText: 'Ya, simpan!',
            cancelButtonText: 'Batal',
            customClass: {
                confirmButton: 'swal2-confirm-button',
                cancelButton: 'swal2-cancel-button'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                e.target.submit(); // Lanjutkan submit form
            }
        });
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Focus pada select produk pertama
        const firstSelect = document.querySelector('select[name="produk[]"]');
        if (firstSelect) {
            firstSelect.focus();
        }

        // Set placeholder awal
        document.querySelectorAll('input[name="harga_jual[]"], input[name="subtotal[]"]').forEach(input => {
            input.placeholder = "0";
        });

        document.getElementById('total').placeholder = "0";
    });
</script>

<!-- Tambahkan CSS untuk memastikan warna tombol -->
<style>
    .swal2-confirm-button {
        background-color: #2563EB !important;
        color: #ffffff !important;
        border: none !important;
    }
    .swal2-cancel-button {
        background-color: #6B7280 !important;
        color: #ffffff !important;
        border: none !important;
    }
</style>
</body>
<?php include '../includes/footer.php'; ?>