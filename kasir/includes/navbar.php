<nav class="navbar shadow-md text-white p-4">
    <div class="container mx-auto flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <img src="../../assets/img/logo_kuning_rem.png" alt="Logo Kuning" style="width: 50px">
            <span class="text-xl font-bold">TetraVolt</span>
        </div>
        <div class="flex items-center space-x-4">
            <div class="relative">
                <button id="notificationBtn"
                    class="flex items-center justify-center h-10 w-10 rounded-full hover:bg-blue-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                        </path>
                    </svg>
                    <?php if ($stok_rendah): ?>
                        <span
                            class="absolute top-0 right-0 h-4 w-4 bg-red-500 rounded-full text-xs flex items-center justify-center">!</span>
                    <?php endif; ?>
                </button>

                <!-- Dropdown Menu untuk Notifikasi -->
                <div id="notificationDropdown"
                    class="hidden absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg z-10">
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 pb-2 border-b">Notifikasi</h3>
                        <?php if ($stok_rendah): ?>
                            <div class="py-3 border-b">
                                <div class="flex items-center text-yellow-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                        </path>
                                    </svg>
                                    <span class="font-medium">Peringatan Stok Rendah</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">
                                    <?php if (!empty($produk_stok_rendah)): ?>
                                        Produk yang perlu restok:
                                        <strong><?= implode(', ', $produk_stok_rendah) ?></strong>
                                        <?php if (count($produk_stok_rendah) >= 3): ?>
                                            dan lainnya...
                                        <?php endif; ?>
                                    <?php else: ?>
                                        Beberapa produk memiliki stok di bawah minimum, segera lakukan restok!
                                    <?php endif; ?>
                                </p>
                                <a href="../laporan/index.php"
                                    class="mt-2 text-sm text-blue-600 hover:text-blue-800 block">Lihat detail</a>
                            </div>
                        <?php else: ?>
                            <p class="py-3 text-gray-600">Tidak ada notifikasi baru</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2">
                    <div class="flex items-center justify-center h-8 w-8 rounded-full bg-blue-200 text-blue-700">
                        <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                    </div>
                    <span><?= $_SESSION['nama']; ?></span>
                </div>

                <a href="../../logout/logout.php"
                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md text-sm">
                    Keluar
                </a>
            </div>
        </div>
</nav>