<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem BBM Lanal Banten</title>
    
    <!-- Load Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Konfigurasi Tailwind untuk Font Inter -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f4f8;
        }
        /* Style untuk tombol Hamburger */
        #mobile-menu-button {
            transition: all 0.3s ease-in-out;
        }
        /* Styling untuk efek border bawah yang lebih halus pada Header */
        .premium-header-ring {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06), 0 0 0 4px rgba(59, 130, 246, 0.1); 
        }

        /* --- CSS UNTUK BACKGROUND GAMBAR HERO SECTION --- */
        .hero-background-image {
            background-image: url('{{ asset("images/kapal.jpg") }}'); 
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }

        .hero-background-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1; 
        }
        
        /* CSS untuk navbar rata kiri-kanan */
        .nav-container {
            width: 100%;
            display: flex;
            justify-content: space-between; /* Membuat konten rata kiri dan kanan */
            align-items: center;
        }
        
        .nav-left {
            display: flex;
            align-items: center;
        }
        
        .nav-right {
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body class="antialiased">

    <!-- Navbar - Tetap gelap dan tegas -->
    <header class="bg-gray-900 shadow-2xl sticky top-0 z-50 premium-header-ring">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- NAVBAR RATA KIRI-KANAN -->
            <div class="nav-container h-16">
                <!-- KIRI: Logo/Judul -->
                <div class="nav-left">
                    <a href="/" class="flex items-center group">
                        <img class="h-8 w-auto mr-3 rounded-full border-2 border-amber-400 ring-2 ring-amber-400/50 group-hover:scale-105 transition duration-300" 
                            src="https://placehold.co/100x100/1e3a8a/ffffff?text=Lanal" 
                            onerror="this.onerror=null;this.src='https://placehold.co/100x100/1e3a8a/ffffff?text=Lanal';"
                            alt="Logo Lanal Banten">
                        <span class="text-xl font-extrabold text-white tracking-wider group-hover:text-gray-200 transition duration-300">
                            Lanal Banten
                        </span>
                    </a>
                </div>

                <!-- TENGAH: Navigasi Menu (Desktop) -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="" class="text-sm font-medium text-gray-300 hover:text-amber-400 transition hover:scale-105">TNI AL</a>
                    <a href="javascript:void(0)" class="text-sm font-medium text-gray-300 hover:text-amber-400 transition hover:scale-105">Alutsista</a>
                    <a href="javascript:void(0)" class="text-sm font-medium text-gray-300 hover:text-amber-400 transition hover:scale-105">Pangkalan</a>
                    <a href="javascript:void(0)" class="text-sm font-medium text-gray-300 hover:text-amber-400 transition hover:scale-105">Operasi</a>
                    <a href="javascript:void(0)" class="text-sm font-medium text-gray-300 hover:text-amber-400 transition hover:scale-105">Berita</a>
                </div>

                <!-- KANAN: Tombol Auth (Desktop) -->
                <div class="nav-right">
                    <!-- Desktop View -->
                    <div class="hidden md:flex items-center space-x-6">
                        @auth
                            <!-- Avatar User (Desktop) -->
                            <div class="flex items-center space-x-3">
                                <span class="text-sm font-medium text-gray-300">{{ Auth::user()->name }}</span>
                                <a href="{{ url('/dashboard') }}" class="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg shadow-xl hover:bg-indigo-700 transition duration-300 transform hover:scale-105">
                                    Dashboard
                                </a>
                            </div>
                        @else
                            <!-- Tombol Login & Register (Desktop) -->
                            <a href="{{ route('login') }}" class="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg shadow-xl hover:bg-indigo-700 transition duration-300 transform hover:scale-105">
                                Log In
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg shadow-xl hover:bg-indigo-700 transition duration-300 transform hover:scale-105">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </div>

                    <!-- Mobile View: Tombol Auth + Hamburger -->
                    <div class="md:hidden flex items-center space-x-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-3 py-1 bg-indigo-600 text-white text-xs font-bold rounded-md hover:bg-indigo-700 transition">
                                Dash
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-3 py-1 bg-indigo-600 text-white text-xs font-bold rounded-md hover:bg-indigo-700 transition">
                                Log In
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-3 py-1 bg-indigo-600 text-white text-xs font-bold rounded-md hover:bg-indigo-700 transition">
                                    Register
                                </a>
                            @endif
                        @endauth
                        
                        <!-- Hamburger Button -->
                        <button id="mobile-menu-button" type="button" class="p-2 text-gray-400 hover:text-white focus:outline-none focus:ring-2 focus:ring-amber-400 rounded-md">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Content -->
        <div id="mobile-menu" class="hidden md:hidden bg-gray-900 border-t border-gray-700">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="javascript:void(0)" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-800 hover:text-amber-400 transition">TNI AL</a>
                <a href="javascript:void(0)" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-800 hover:text-amber-400 transition">Alutsista</a>
                <a href="javascript:void(0)" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-800 hover:text-amber-400 transition">Pangkalan</a>
                <a href="javascript:void(0)" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-800 hover:text-amber-400 transition">Operasi</a>
                <a href="javascript:void(0)" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-800 hover:text-amber-400 transition">Berita</a>
                <div class="pt-4 border-t border-gray-700 mt-2">
                    @auth
                        <div class="px-3 py-2 text-sm text-gray-400">
                            Login sebagai: <span class="text-amber-400">{{ Auth::user()->name }}</span>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-2 px-3">
                            <a href="{{ route('login') }}" class="px-3 py-2 bg-indigo-600 text-white text-sm font-bold text-center rounded-md hover:bg-indigo-700 transition">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="px-3 py-2 bg-gray-800 text-white text-sm font-bold text-center rounded-md hover:bg-gray-700 transition">
                                Register
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main>
        
        <!-- Hero Section -->
        <div class="bg-indigo-900 text-white py-24 sm:py-36 border-b-8 border-indigo-700 hero-background-image">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center hero-content">
                <p class="text-lg font-semibold text-amber-400 mb-2 tracking-widest uppercase">
                    Pusat Komando Logistik
                </p>
                <h1 class="text-5xl sm:text-7xl font-extrabold mb-6 leading-tight drop-shadow-lg">
                    Manajemen Bahan Bakar Terdepan
                </h1>
                <p class="text-xl sm:text-2xl font-light mb-10 opacity-90 max-w-4xl mx-auto">
                    memastikan presisi, keamanan, dan efisiensi tertinggi dalam pengadaan dan distribusi Bahan Bakar Minyak untuk seluruh armada strategis Lanal Banten.
                </p>
                    <a href="#features" class="inline-block px-10 py-3 border-2 border-white text-white font-bold text-lg rounded-full hover:bg-white hover:text-indigo-900 transition duration-300">
                        Eksplorasi Fitur
                    </a>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <section id="features" class="py-20 sm:py-28 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-center text-gray-900 mb-16">
                    Meningkatkan Integritas dan Transparansi Operasional
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    
                    <!-- Feature Card 1 -->
                    <div class="bg-white p-8 rounded-xl shadow-2xl border-t-8 border-blue-600 transform hover:shadow-3xl hover:translate-y-[-4px] transition duration-300">
                        <div class="text-5xl text-blue-600 mb-4">
                            <span class="inline-block transform rotate-12">⏱️</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Audit Stok & Presisi</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Pemantauan kuantitas BBM secara real-time dengan sensor terintegrasi. Memastikan stok 100% sesuai di setiap depo.
                        </p>
                    </div>
                    
                    <!-- Feature Card 2 -->
                    <div class="bg-white p-8 rounded-xl shadow-2xl border-t-8 border-green-600 transform hover:shadow-3xl hover:translate-y-[-4px] transition duration-300">
                        <div class="text-5xl text-green-600 mb-4">
                            <span class="inline-block transform scale-x-[-1]">🗄️</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Log Transaksi Kredibel</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Seluruh riwayat transaksi (pengambilan dan suplai) terekam secara digital, menyediakan bukti audit yang kokoh dan tidak dapat dimanipulasi.
                        </p>
                    </div>
                    
                    <!-- Feature Card 3 -->
                    <div class="bg-white p-8 rounded-xl shadow-2xl border-t-8 border-amber-600 transform hover:shadow-3xl hover:translate-y-[-4px] transition duration-300">
                        <div class="text-5xl text-amber-600 mb-4">
                            <span class="inline-block">🚢</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Optimalisasi Armada</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Alokasi BBM berbasis kebutuhan per unit kapal/kendaraan taktis, memungkinkan analisis konsumsi untuk efisiensi biaya.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to Action Section -->
        <section class="bg-indigo-600 py-16 border-t-8 border-amber-400">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl font-extrabold text-white mb-4">
                    Jaminan Keandalan Logistik Militer
                </h2>
                <p class="text-xl text-indigo-200 mb-8">
                    Sistem ini adalah fondasi bagi kesiapan operasional Lanal Banten. Segera otentikasi untuk mengakses data komando.
                </p>
                <a href="{{ route('login') }}" class="inline-block px-12 py-4 bg-amber-400 text-indigo-900 font-black text-xl rounded-full shadow-2xl hover:bg-amber-300 transition duration-300 transform hover:scale-[1.03] ring-4 ring-amber-200/50">
                    Login ke Command Center
                </a>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-center text-center sm:text-left">
                <p class="text-sm">
                    &copy; {{ date('Y') }} Fuel+ Command. **Dedicated System for Lanal Banten**.
                </p>
                <div class="mt-4 sm:mt-0 space-x-4 text-sm">
                    <a href="javascript:void(0)" class="hover:text-amber-400 transition">Regulasi</a>
                    <a href="javascript:void(0)" class="hover:text-amber-400 transition">Kontak Resmi</a>
                </div>
            </div>
            
            <div class="mt-4 text-center text-xs text-gray-600">
                Laravel v{{ Illuminate\Foundation\Application::VERSION ?? '10' }} (PHP v{{ PHP_VERSION ?? '8.2' }})
            </div>
        </div>
    </footer>

    <!-- JavaScript untuk Mobile Menu -->
    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

</body>
</html>