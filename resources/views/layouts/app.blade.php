<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'SI-BBM | LANAL BANTEN') }}</title> 
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- SweetAlert2 untuk Notifikasi Dashboard --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --sidebar-w: 265px;
            --sidebar-c: 88px;
            --smooth-ease: cubic-bezier(0.23, 1, 0.32, 1);
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7fa; }

        #main-sidebar {
            width: var(--sidebar-w);
            transition: width 0.4s var(--smooth-ease);
            will-change: width;
            backface-visibility: hidden;
        }

        #app-wrapper.sidebar-collapsed #main-sidebar {
            width: var(--sidebar-c);
        }

        .sidebar-text, #sidebar-brand-text {
            display: inline-block;
            transition: opacity 0.3s var(--smooth-ease), transform 0.3s var(--smooth-ease);
            white-space: nowrap;
        }

        #app-wrapper.sidebar-collapsed .sidebar-text, 
        #app-wrapper.sidebar-collapsed #sidebar-brand-text {
            opacity: 0;
            transform: translateX(-15px);
            pointer-events: none;
        }

        #sidebar-logo {
            width: 5.5rem;
            height: 5.5rem;
            transition: transform 0.4s var(--smooth-ease);
        }

        #app-wrapper.sidebar-collapsed #sidebar-logo { transform: scale(0.6); }

        .menu-item { 
            padding-top: 0.7rem !important; 
            padding-bottom: 0.7rem !important;
            margin-bottom: 3px !important;
            transition: all 0.2s ease; 
        }
        
        .icon-box {
            width: 2.2rem !important;
            height: 2.2rem !important;
            font-size: 1.4rem !important;
        }

        .sidebar-text {
            font-size: 13px !important;
            font-weight: 800 !important;
            color: #000000 !important;
            text-transform: uppercase;
        }

        .menu-item.bg-indigo-600 .sidebar-text { color: #ffffff !important; }

        .menu-item:hover {
            background-color: #f0f4ff !important;
            transform: translateX(4px);
        }

        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="antialiased overflow-x-hidden text-slate-900">

    {{-- ⚓ INDIKATOR LOADING SACRED VERSION: LOGO RESMI LANAL BANTEN (SUPER SANGAR) --}}
    <div id="global-loader" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-slate-950/90 backdrop-blur-md transition-all duration-500 hidden>
        <div class="flex flex-col items-center gap-6 text-center">
            
            {{-- AREA LOGO DENGAN EFEK PULSA RADAR MILITER --}}
            <div class="relative flex items-center justify-center w-36 h-36">
                <div class="absolute inset-0 rounded-full border-2 border-indigo-500/40 animate-ping duration-1000"></div>
                <div class="absolute inset-4 rounded-full border border-amber-500/30 animate-ping duration-750"></div>
                
                <div class="absolute inset-2 rounded-full border-4 border-dashed border-indigo-600/40 animate-[spin_20s_linear_infinite]"></div>
                
                <img class="relative z-10 w-24 h-24 object-contain drop-shadow-[0_0_20px_rgba(79,70,229,0.6)] animate-shimmer" 
                     src="{{ asset('images/logo_lanal.png') }}" 
                     alt="Loading Logo Lanal Banten">
            </div>

            {{-- TEKS KOMANDO RESMI --}}
            <div class="space-y-1.5">
                <p class="text-sm font-black uppercase tracking-[0.35em] text-white italic drop-shadow-md">
                    PANGKALAN TNI AL BANTEN
                </p>
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-amber-400/90 italic flex items-center justify-center gap-2">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-ping"></span>
                    OTENTIKASI SISTEM LOGISTIK...
                </p>
            </div>
        </div>
    </div>
    
    <div id="app-wrapper" class="flex h-screen overflow-hidden">

        {{-- 1. SIDEBAR --}}
        <aside id="main-sidebar" class="bg-white shadow-[10px_0_30px_rgba(0,0,0,0.05)] h-full flex-shrink-0 relative z-30 flex flex-col border-r border-slate-200">
            
            <div id="brand-area" class="flex flex-col items-center justify-center border-b-2 border-indigo-600 bg-slate-50 py-6">
                <img id="sidebar-logo" class="object-contain drop-shadow-xl" 
                     src="{{ asset('images/logo_lanal.png') }}"  
                     alt="Logo Lanal Banten">
                
                <div id="sidebar-brand-text" class="mt-3 text-center">
                    <h2 class="text-lg font-black text-black uppercase tracking-tighter leading-none italic">SI-BBM</h2>
                    <p class="text-[10px] text-indigo-700 font-black uppercase tracking-[0.2em] mt-1 leading-none">Lanal Banten</p>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5 scrollbar-hide">
                @php
                    $menus = [
                        ['name' => 'Dashboard', 'icon' => '🏠', 'route' => route('dashboard')],
                        ['name' => 'Permintaan BBM', 'icon' => '📝', 'route' => route('permintaan-bbm.index'), 'is_notif' => true],
                        ['name' => 'Data Alutsista', 'icon' => '🚢', 'route' => route('alutsista.index')], 
                        ['name' => 'BBM Masuk', 'icon' => '🚚', 'route' => route('bbm-masuk.index')],
                        ['name' => 'Pemakaian BBM', 'icon' => '⛽', 'route' => route('pemakaian-bbm.index')],
                        ['name' => 'Stok BBM', 'icon' => '📊', 'route' => route('data-bbm.index')],
                        ['name' => 'Laporan BBM', 'icon' => '📑', 'route' => route('laporan.index')],
                        ['name' => 'Operator SPBU', 'icon' => '👨‍✈️', 'route' => route('operator-spbu.index')],
                        ['name' => 'Pengaturan Akun', 'icon' => '👥', 'route' => route('users.index')],
                    ];
                @endphp

                @foreach($menus as $menu)
                    <a href="{{ $menu['route'] }}" 
                       class="menu-item flex items-center justify-between px-4 rounded-xl transition-all
                       {{ request()->url() == $menu['route'] ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'text-black hover:text-indigo-700' }}">
                        <div class="flex items-center">
                            <div class="icon-box flex items-center justify-center flex-shrink-0">
                                {{ $menu['icon'] }}
                            </div>
                            <span class="sidebar-text ml-3">
                                {{ $menu['name'] }}
                            </span>
                        </div>

                        {{-- BADGE ANGKA MERAH UNTUK PERMINTAAN --}}
                        @if(isset($menu['is_notif']))
                            @php
                                $pendingCount = \DB::table('tbl_permintaan_bbm')->where('status', 'PENDING')->count();
                            @endphp
                            @if($pendingCount > 0)
                                <span class="sidebar-text bg-rose-500 text-white text-[10px] px-2 py-0.5 rounded-full animate-bounce shadow-sm">
                                    {{ $pendingCount }}
                                </span>
                            @endif
                        @endif
                    </a>
                @endforeach
            </nav>
            
            <div class="p-3 border-t border-slate-200">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center p-3 rounded-xl text-rose-600 hover:bg-rose-50 w-full font-black transition-all">
                        <div class="icon-box flex items-center justify-center flex-shrink-0">🚪</div>
                        <span class="sidebar-text ml-3 !text-rose-600">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- 2. MAIN CONTENT AREA --}}
        <main id="main-content" class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 sticky top-0 z-20">
                <div class="max-w-full mx-auto py-3 px-8 flex justify-between items-center">
                    <div class="flex items-center gap-6">
                        <button id="toggle-sidebar" class="w-11 h-11 flex items-center justify-center text-black hover:bg-slate-100 rounded-xl transition-all">
                            <i class="fas fa-bars-staggered text-xl"></i>
                        </button>
                        <h1 class="hidden md:block text-xs font-black text-black uppercase tracking-widest italic">
                            {{ $header ?? 'Logistics Intel System' }}
                        </h1>
                    </div>

                    <div class="flex items-center gap-4 pr-2 pl-6 py-2 rounded-2xl border-2 border-slate-100 group">
                        <div class="text-right hidden md:block pr-4 border-r-2 border-slate-100">
                            <p class="text-[11px] font-black text-black uppercase leading-none">{{ Auth::user()->name }}</p>
                            <p class="text-[9px] text-indigo-600 font-bold uppercase mt-1 italic tracking-widest">Administrator</p>
                        </div>
                        <img class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-md" 
                             src="{{ asset('images/admin.jpg') }}" 
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4F46E5&color=fff&bold=true'">
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto">
                @yield('content')
            </div>
        </main>
    </div>

    @livewireScripts
    
    {{-- EFEK ANIMASI KHUSUS UNTUK LOGO AGAR LEBIH HIDUP --}}
    <style>
        @keyframes logoShimmer {
            0%, 100% { filter: drop-shadow(0 0 15px rgba(79,70,229,0.4)) brightness(1); }
            50% { filter: drop-shadow(0 0 30px rgba(245,158,11,0.8)) brightness(1.2); }
        }
        .animate-shimmer {
            animation: logoShimmer 2s ease-in-out infinite;
        }
    </style>

    {{-- SCRIPT INTERAKTIF LOGIC --}}
    <script>
        let currentPending = 0;
        const loader = document.getElementById('global-loader');

        // A. Sembunyikan loader otomatis setelah DOM selesai dimuat penuh
        if (loader) {
            loader.classList.add('hidden');
        }

        // B. Munculkan loader tiap kali menu navigasi <a> di-klik
        document.querySelectorAll('a').forEach(function (link) {
            if (
                link.href && 
                !link.href.startsWith('#') && 
                !link.href.startsWith('javascript:') && 
                !link.getAttribute('target') &&
                !link.closest('form')
            ) {
                link.addEventListener('click', function () {
                    if (loader) loader.classList.remove('hidden');
                });
            }
        });

        // C. Munculkan loader tiap kali ada form submit (Simpan data / Hapus permanen)
        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function () {
                if (loader) loader.classList.remove('hidden');
            });
        });

        // D. Cegah loading macet ketika menekan tombol "Back" di browser
        window.addEventListener('pageshow', function (event) {
            if (loader && event.persisted) {
                loader.classList.add('hidden');
            }
        });

        // 1. Minta Izin Desktop Notification
        if (Notification.permission !== "granted") {
            Notification.requestPermission();
        }

        // 2. Fungsi Jalankan Suara & Pop-up Desktop
        function playNotification(jumlah) {
            const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
            audio.play();

            if (Notification.permission === "granted") {
                const n = new Notification("⚓ SI-BBM LANAL BANTEN", {
                    body: "Ada " + jumlah + " Permintaan BBM Baru Menunggu Persetujuan!",
                    icon: "{{ asset('images/logo_lanal.png') }}"
                });
                n.onclick = () => { window.focus(); window.location.href = "{{ route('permintaan-bbm.index') }}"; };
            }

            Swal.fire({
                title: 'PERMINTAAN MASUK!',
                text: `Terdapat ${jumlah} data pending baru.`,
                icon: 'warning',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
            });
        }

        // 3. Polling Setiap 20 Detik
        setInterval(function() {
            fetch('/cek-permintaan-baru')
                .then(response => response.json())
                .then(data => {
                    if (data.ada_baru && data.jumlah > currentPending) {
                        playNotification(data.jumlah);
                    }
                    currentPending = data.jumlah;
                })
                .catch(err => console.log('Notif Error: ', err));
        }, 20000);

        // Sidebar Toggle Logic
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.getElementById('app-wrapper');
            const toggleBtn = document.getElementById('toggle-sidebar');

            if (localStorage.getItem('sidebar-collapsed') === 'true') {
                wrapper.classList.add('sidebar-collapsed');
            }

            toggleBtn.addEventListener('click', function() {
                window.requestAnimationFrame(() => {
                    wrapper.classList.toggle('sidebar-collapsed');
                    localStorage.setItem('sidebar-collapsed', wrapper.classList.contains('sidebar-collapsed'));
                });
            });
        });
    </script>
</body>
</html>