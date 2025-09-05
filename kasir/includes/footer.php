<!-- Footer -->
<footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white pt-8 pb-6 mt-8 shadow-inner">
        <div class="container mx-auto px-4">
            <!-- Section Atas Footer -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-6">
                <!-- Tentang Kami -->
                <div>
                    <div class="flex items-center mb-4">
                        <img src="../../assets/img/logo_kuning_rem.png" alt="Logo Kuning" class="h-8 mr-2">
                        <h3 class="text-xl font-bold text-blue-300">TetraVolt</h3>
                    </div>
                    <p class="text-gray-400 text-sm">
                        TetraVolt adalah sistem manajemen inventarisasi dan penjualan terpadu yang membantu Anda mengelola bisnis dengan lebih efisien dan terstruktur.
                    </p>
                </div>

                <!-- Link Cepat -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-blue-300">Menu Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li>
                            <a href="../dashboard/index.php" class="text-gray-400 hover:text-white flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                FAQ
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-700 my-4"></div>

            <!-- Bagian Bawah Footer -->
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <p class="text-sm text-gray-400">
                        &copy; <?= date('Y'); ?> TetraVolt. Semua Hak Dilindungi.
                    </p>
                </div>
                
                <!-- Media Sosial -->
                <div class="flex space-x-4">
                    <a href="https://web.facebook.com/?locale=id_ID&_rdc=1&_rdr#" class="text-gray-400 hover:text-white" aria-label="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/>
                        </svg>
                    </a>
                    <a href="https://x.com/i/flow/login?input_flow_data=%7B%22requested_variant%22%3A%22eyJsYW5nIjoiZW4ifQ%3D%3D%22%7D" class="text-gray-400 hover:text-white" aria-label="Twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/" class="text-gray-400 hover:text-white" aria-label="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                        </svg>
                    </a>
                    <a href="https://www.youtube.com/" class="text-gray-400 hover:text-white" aria-label="YouTube">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21.593 7.203a2.506 2.506 0 00-1.762-1.766C18.265 5.007 12 5 12 5s-6.264-.007-7.831.44a2.56 2.56 0 00-1.766 1.778c-.44 1.61-.44 4.967-.44 4.967s0 3.356.44 4.966c.243.868.912 1.523 1.766 1.767 1.582.44 7.83.44 7.83.44s6.265 0 7.831-.44a2.51 2.51 0 001.767-1.767c.44-1.61.44-4.966.44-4.966s.009-3.357-.437-4.967zm-11.616 8.03V8.967l5.234 3.141-5.234 3.125z"/>
                        </svg>
                    </a>
                </div>
            </div>
            
            <!-- Informasi Versi Aplikasi -->
            <div class="text-center mt-6">
                <p class="text-xs text-gray-500">TetraVolt v1.2.3 | Terakhir diperbarui: April 2025</p>
            </div>
        </div>
    </footer>
    <!-- JavaScript -->
    <script>
        // Toggle Notifikasi
        document.getElementById('notificationBtn').addEventListener('click', function() {
            document.getElementById('notificationDropdown').classList.toggle('hidden');
        });
        
        // Tutup dropdown saat klik di luar
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('notificationDropdown');
            const btn = document.getElementById('notificationBtn');
            
            if (!dropdown.contains(event.target) && !btn.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</html>