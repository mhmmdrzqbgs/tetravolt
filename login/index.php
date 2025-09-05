<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - TetraVolt</title>
  <!-- Ikon Gambar (Favicon) -->
  <link rel="icon" href="../assets/img/logo_kuning_rem.png" type="image/png">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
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
          },
          animation: {
            'gradient': 'gradient 15s ease infinite',
          },
          keyframes: {
            gradient: {
              '0%, 100%': { backgroundPosition: '0% 50%' },
              '50%': { backgroundPosition: '100% 50%' },
            },
          }
        }
      }
    }
  </script>
  <style>
    .gradient-bg {
      background: linear-gradient(-45deg, #0284c7, #1e40af, #4f46e5, #0369a1);
      background-size: 400% 400%;
      animation: gradient 15s ease infinite;
    }
    @keyframes gradient {
      0% {
        background-position: 0% 50%;
      }
      50% {
        background-position: 100% 50%;
      }
      100% {
        background-position: 0% 50%;
      }
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
  <!-- Navbar Singkat untuk Konsistensi UI -->
  <nav class="bg-brand-700 shadow-md text-white p-4 md:hidden">
    <div class="container mx-auto flex justify-center items-center">
      <div class="flex items-center space-x-3">
        <img src="../assets/img/logo_kuning_rem.png" alt="Logo TetraVolt" style="width: 40px">
        <span class="text-xl font-bold">TetraVolt</span>
      </div>
    </div>
  </nav>

  <div class="min-h-screen flex flex-col md:flex-row">
    <!-- Left panel - decorative side with animated gradient -->
    <div class="hidden md:flex md:w-1/2 gradient-bg items-center justify-center p-12">
      <div class="max-w-md text-center">
        <div class="mb-8">
          <img src="../assets/img/logo_kuning_rem.png" alt="TetraVolt" style="width: 180px;" class="mx-auto">
        </div>
        <h1 class="text-3xl font-bold text-white mb-6">TetraVolt</h1>
        <p class="text-xl text-white opacity-90 mb-4">Sistem Informasi Inventaris dan Penjualan Komponen Elektronika</p>
        <p class="text-white opacity-80 text-lg">Kelola inventaris dan penjualan komponen elektronika secara efisien, akurat, dan real-time dengan antarmuka yang mudah digunakan.</p>
        <a href="../index.php" class="mt-6 px-6 py-3 bg-transparent border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-blue-700 transition duration-300 inline-flex items-center justify-center">
          <i class="fas fa-signout-circle mr-2"></i> Kembali ke Landing Page
        </a>
      </div>
    </div>
    
    <!-- Right panel - login form -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-6">
      <div class="w-full max-w-md">
        <!-- Logo for mobile -->
        <div class="md:hidden text-center mb-8">
          <img src="../assets/img/logo_kuning_rem.png" alt="TetraVolt" style="width: 100px;" class="mx-auto">
          <h2 class="text-2xl font-bold text-brand-700 mt-3">TetraVolt</h2>
        </div>
      
        <!-- Form container -->
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
          <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold text-brand-700">Selamat Datang Kembali</h2>
            <p class="text-gray-500 mt-2">Silakan masukkan kredensial Anda untuk melanjutkan</p>
          </div>
          
          <div id="pesan-error" class="hidden mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-md text-sm">
            <div class="flex">
              <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
              </div>
              <div class="ml-3">
                <p id="pesan-error-text"></p>
              </div>
            </div>
          </div>
          
          <form action="proses.php" method="POST">
            <div class="space-y-5">
              <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                <div class="relative rounded-md shadow-sm">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                  </div>
                  <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    placeholder="nama@perusahaan.com" 
                    required 
                    autofocus
                    class="pl-10 w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors"
                  >
                </div>
              </div>
              
              <div>
                <div class="flex items-center justify-between mb-1">
                  <label for="kata_sandi" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                  <a href="#" class="text-sm text-brand-600 hover:text-brand-800">Lupa kata sandi?</a>
                </div>
                <div class="relative rounded-md shadow-sm">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                  </div>
                  <input 
                    id="kata_sandi" 
                    name="kata_sandi" 
                    type="password" 
                    placeholder="Minimal 8 karakter" 
                    required
                    class="pl-10 w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors"
                  >
                  <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <button type="button" id="togglePassword" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
              
              <div class="flex items-center justify-between">
                <div class="flex items-center">
                  <input type="checkbox" id="remember" name="remember" class="h-4 w-4 text-brand-600 focus:ring-brand-500 border-gray-300 rounded">
                  <label for="remember" class="ml-2 block text-sm text-gray-700">Ingat saya</label>
                </div>
              </div>
              
              <div>
                <button 
                  type="submit" 
                  class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-colors"
                >
                  Masuk
                </button>
              </div>
            </div>
          </form>
        </div>
        
        <p class="mt-8 text-center text-sm text-gray-500">
          &copy; <?php echo date('Y'); ?> TetraVolt. Seluruh hak dilindungi undang-undang.
        </p>
      </div>
    </div>
  </div>

  <script>
    // Tampilkan pesan error jika ada
    document.addEventListener('DOMContentLoaded', function() {
      const urlParams = new URLSearchParams(window.location.search);
      const pesan = urlParams.get('pesan');
      
      if (pesan) {
        const pesanError = document.getElementById('pesan-error');
        const pesanErrorText = document.getElementById('pesan-error-text');
        
        pesanErrorText.textContent = pesan;
        pesanError.classList.remove('hidden');
      }
    });

    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
      const passwordInput = document.getElementById('kata_sandi');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        this.innerHTML = `
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
          </svg>
        `;
      } else {
        passwordInput.type = 'password';
        this.innerHTML = `
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
        `;
      }
    });
  </script>
</body>
</html>