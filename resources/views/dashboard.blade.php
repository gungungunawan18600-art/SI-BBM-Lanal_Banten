@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
{{-- KUNCI FLUID: Menggunakan w-full dan bg asli tanpa pembatas max-w --}}
<div class="py-8 bg-gray-50 min-h-screen w-full overflow-x-hidden">
    <div class="w-full px-4 md:px-8 space-y-12">
        
        {{-- Welcome Card - Elegance Blue Gradient (Asli 100% Full-Width) --}}
        <div class="w-full">
            <div class="bg-gradient-to-r from-blue-900 to-teal-700 rounded-3xl shadow-2xl p-8 md:p-10 text-white transform hover:scale-[1.005] transition-transform duration-500 ease-out">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <h1 class="text-3xl md:text-5xl font-extrabold mb-2 tracking-tight">Selamat Datang, 
                            <span class="text-amber-300">{{ Auth::user()->name ?? 'User' }}</span>!
                        </h1>
                        <p class="text-blue-200 text-lg md:text-xl opacity-90 font-light mt-1">
                            Sistem Manajemen BBM Lanal Banten: Kendali Penuh di Ujung Jari Anda.
                        </p>
                    </div>
                    <div class="mt-6 md:mt-0 flex-shrink-0">
                        <div class="flex items-center space-x-3 bg-white/20 backdrop-blur-sm rounded-full px-5 py-2.5 border border-white/30 w-fit">
                            <i class="fas fa-calendar-alt text-amber-300 text-xl"></i>
                            <span class="font-semibold text-lg">{{ now()->translatedFormat('l, d F Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistik Cards - Modern & Real-time --}}
        <div class="w-full">
            <h2 class="text-2xl font-black text-slate-800 mb-6 border-b-2 border-slate-100 pb-3 flex items-center tracking-tight">
                <i class="fas fa-th-large text-indigo-600 mr-3"></i> RINGKASAN UTAMA
            </h2>

            {{-- Grid Responsif Aman: 1 Kolom di HP, 2 di Tablet, 4 di PC/Laptop --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                {{-- Card 1: Total Alutsista --}}
                <div class="bg-white rounded-2xl shadow-xl border-l-4 border-blue-600 hover:shadow-2xl transition-all duration-300 group transform hover:-translate-y-2">
                    <div class="p-6">
                        <div class="flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-slate-400 text-xs font-black uppercase tracking-[0.1em] mb-1 truncate">Total Alutsista</p>
                                <p class="text-4xl font-black text-slate-800 tracking-tighter truncate">{{ number_format($totalAlutsista) }}</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-2xl group-hover:bg-blue-600 group-hover:rotate-12 transition-all duration-300 flex-shrink-0">
                                <i class="fas fa-ship text-3xl text-blue-600 group-hover:text-white"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-50 flex items-center text-[10px] font-bold text-slate-400 uppercase italic">
                            <i class="fas fa-check-circle text-blue-500 mr-2"></i> Unit Terdaftar Aktif
                        </div>
                    </div>
                </div>

                {{-- Card 2: Pengambilan BBM (Bulan Ini) --}}
                <div class="bg-white rounded-2xl shadow-xl border-l-4 border-emerald-500 hover:shadow-2xl transition-all duration-300 group transform hover:-translate-y-2">
                    <div class="p-6">
                        <div class="flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-slate-400 text-xs font-black uppercase tracking-[0.1em] mb-1 truncate">Pengambilan (Bln Ini)</p>
                                <p class="text-4xl font-black text-slate-800 tracking-tighter truncate">{{ number_format($pengambilanBBM) }}</p>
                            </div>
                            <div class="bg-emerald-50 p-4 rounded-2xl group-hover:bg-emerald-500 group-hover:rotate-12 transition-all duration-300 flex-shrink-0">
                                <i class="fas fa-file-import text-3xl text-emerald-500 group-hover:text-white"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-50 flex items-center text-[10px] font-bold text-slate-400 uppercase italic">
                            <i class="fas fa-arrow-down text-emerald-500 mr-2"></i> Transaksi Masuk
                        </div>
                    </div>
                </div>

                {{-- Card 3: Pemakaian BBM (Total) --}}
                <div class="bg-white rounded-2xl shadow-xl border-l-4 border-amber-500 hover:shadow-2xl transition-all duration-300 group transform hover:-translate-y-2">
                    <div class="p-6">
                        <div class="flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-slate-400 text-xs font-black uppercase tracking-[0.1em] mb-1 truncate">Pemakaian (Total)</p>
                                <p class="text-4xl font-black text-slate-800 tracking-tighter truncate">{{ number_format($pemakaianBBM) }}</p>
                            </div>
                            <div class="bg-amber-50 p-4 rounded-2xl group-hover:bg-amber-500 group-hover:rotate-12 transition-all duration-300 flex-shrink-0">
                                <i class="fas fa-gas-pump text-3xl text-amber-500 group-hover:text-white"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-50 flex items-center text-[10px] font-bold text-slate-400 uppercase italic">
                            <i class="fas fa-minus-circle text-amber-500 mr-2"></i> Jumlah Transaksi Keluar
                        </div>
                    </div>
                </div>

                {{-- Card 4: Aktivitas Hari Ini (Live Indikator) --}}
                <div class="bg-indigo-900 rounded-2xl shadow-xl border-l-4 border-indigo-400 hover:shadow-2xl transition-all duration-300 group transform hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute -right-2 -top-2 w-20 h-20 bg-indigo-800 rounded-full blur-3xl opacity-50"></div>
                    <div class="p-6 relative z-10">
                        <div class="flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-indigo-300 text-xs font-black uppercase tracking-[0.1em] mb-1 truncate">Log Hari Ini</p>
                                <p class="text-4xl font-black text-white tracking-tighter truncate">{{ number_format($aktivitasHariIni) }}</p>
                            </div>
                            <div class="bg-indigo-800 p-4 rounded-2xl group-hover:scale-110 transition-all duration-300 border border-indigo-700 flex-shrink-0">
                                <i class="fas fa-bolt text-3xl text-indigo-400 group-hover:text-yellow-400"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-indigo-800 flex items-center text-[10px] font-bold text-indigo-300 uppercase italic">
                            <span class="relative flex h-2 w-2 mr-2 flex-shrink-0">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                            Live Update Aktivitas
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions - Futuristic Buttons --}}
        <div class="w-full">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2 flex items-center">
                <i class="fas fa-bolt text-amber-500 mr-3"></i> Akses Cepat
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Action 1 --}}
                <a href="{{ route('alutsista.create') }}" class="group relative block p-px bg-white rounded-xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-indigo-600 transform group-hover:scale-[1.02] transition-transform duration-500 rounded-xl opacity-10"></div>
                    <div class="p-6 bg-white rounded-xl relative z-10">
                        <div class="flex items-start gap-4">
                            <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-4 rounded-full shadow-lg group-hover:shadow-blue-400/50 transition-shadow duration-300 flex-shrink-0">
                                <i class="fas fa-plus text-white text-2xl"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-xl font-bold text-gray-900 mb-1 truncate">Tambah Alutsista Baru</h3>
                                <p class="text-sm text-gray-600 line-clamp-2">Daftarkan kapal atau kendaraan operasional baru.</p>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-blue-600 font-semibold group-hover:text-indigo-700 transition-colors text-sm">
                                Mulai Input <i class="fas fa-angle-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </div>
                    </div>
                </a>

                {{-- Action 2 --}}
                <a href="{{ route('alutsista.index') }}" class="group relative block p-px bg-white rounded-xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-r from-teal-500 to-cyan-600 transform group-hover:scale-[1.02] transition-transform duration-500 rounded-xl opacity-10"></div>
                    <div class="p-6 bg-white rounded-xl relative z-10">
                        <div class="flex items-start gap-4">
                            <div class="bg-gradient-to-br from-teal-600 to-cyan-700 p-4 rounded-full shadow-lg group-hover:shadow-teal-400/50 transition-shadow duration-300 flex-shrink-0">
                                <i class="fas fa-list-alt text-white text-2xl"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-xl font-bold text-gray-900 mb-1 truncate">Kelola Data Alutsista</h3>
                                <p class="text-sm text-gray-600 line-clamp-2">Lihat, edit, atau hapus data unit yang terdaftar.</p>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-teal-600 font-semibold group-hover:text-cyan-700 transition-colors text-sm">
                                Akses Data <i class="fas fa-angle-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </div>
                    </div>
                </a>

                {{-- Action 3 --}}
                <a href="{{ route('data-bbm.index') }}" class="group relative block p-px bg-white rounded-xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-fuchsia-600 transform group-hover:scale-[1.02] transition-transform duration-500 rounded-xl opacity-10"></div>
                    <div class="p-6 bg-white rounded-xl relative z-10">
                        <div class="flex items-start gap-4">
                            <div class="bg-gradient-to-br from-purple-600 to-fuchsia-700 p-4 rounded-full shadow-lg group-hover:shadow-purple-400/50 transition-shadow duration-300 flex-shrink-0">
                                <i class="fas fa-chart-area text-white text-2xl"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-xl font-bold text-gray-900 mb-1 truncate">Analisis Stok BBM</h3>
                                <p class="text-sm text-gray-600 line-clamp-2"> Analisa stok BBM dan tinjau performa.</p>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-purple-600 font-semibold group-hover:text-fuchsia-700 transition-colors text-sm">
                                Lihat Laporan <i class="fas fa-angle-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        {{-- Grafik section --}}
        <div class="w-full bg-white p-6 md:p-8 rounded-[2.5rem] shadow-2xl border border-slate-100 group transition-all duration-500">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 w-full">
                <div>
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-widest flex items-center">
                        <span class="w-2 h-8 bg-indigo-600 rounded-full mr-3 animate-pulse"></span>
                        Tren Konsumsi BBM (Real-time)
                    </h3>
                    <p class="text-[10px] font-bold text-slate-400 mt-1 italic pl-5 tracking-wider">Perbandingan distribusi Pertalite vs Solar</p>
                </div>
                <div class="flex items-center gap-3 bg-slate-50 px-5 py-2.5 rounded-2xl border border-slate-100 flex-shrink-0">
                    <div class="flex gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-rose-500 shadow-sm shadow-rose-200"></span>
                        <span class="w-3 h-3 rounded-full bg-indigo-500 shadow-sm shadow-indigo-200"></span>
                    </div>
                    <span class="text-[10px] font-black text-slate-600 uppercase tracking-tighter">Multi-Stream Data Sync</span>
                </div>
            </div>

            <div class="relative w-full h-[320px] md:h-[380px]">
                <canvas id="bbmTrendChart"></canvas>
            </div>
        </div>

        {{-- System Overview - Detailed Panel --}}
        <div class="w-full">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2 flex items-center">
                <i class="fas fa-microchip text-blue-600 mr-3"></i> Status Teknis
            </h2>
            <div class="bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden p-6 md:p-8 w-full">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    {{-- System Status --}}
                    <div class="border-l-4 border-blue-500 pl-4 min-w-0">
                        <h3 class="font-bold text-lg text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-server text-blue-500 mr-2"></i> Kinerja Server
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg gap-2 text-sm">
                                <span class="text-gray-600 font-medium truncate">Database (MySQL)</span>
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full shadow-sm flex-shrink-0">
                                    <i class="fas fa-check-circle mr-1"></i> Normal
                                </span>
                            </div>
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg gap-2 text-sm">
                                <span class="text-gray-600 font-medium truncate">Aplikasi (Laravel)</span>
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full shadow-sm flex-shrink-0">
                                    <i class="fas fa-check-circle mr-1"></i> Stabil
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Data Integrity --}}
                    <div class="border-l-4 border-purple-500 pl-4 min-w-0">
                        <h3 class="font-bold text-lg text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-database text-purple-500 mr-2"></i> Integritas Data
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg gap-2 text-sm">
                                <span class="text-gray-600 font-medium truncate">Data Alutsista</span>
                                <span class="font-bold text-gray-900 flex-shrink-0">{{ $totalAlutsista > 0 ? 'Tersedia' : 'Kosong' }}</span>
                            </div>
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg gap-2 text-sm">
                                <span class="text-gray-600 font-medium truncate">Update Terakhir</span>
                                <span class="text-gray-600 text-xs font-semibold truncate">{{ now()->format('H:i:s, d M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- User & Version --}}
                    <div class="border-l-4 border-amber-500 pl-4 min-w-0">
                        <h3 class="font-bold text-lg text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-info-circle text-amber-500 mr-2"></i> Informasi Aplikasi
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg gap-2 text-sm">
                                <span class="text-gray-600 font-medium truncate">Pengguna Aktif</span>
                                <span class="font-bold text-gray-900 flex-shrink-0">1 USER</span>
                            </div>
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg gap-2 text-sm">
                                <span class="text-gray-600 font-medium truncate">Versi Sistem</span>
                                <span class="text-gray-600 text-xs font-semibold truncate">v1.0.0 (Gun Gun Gunawan)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Load Library --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('bbmTrendChart');
        if (!ctx) return;

        const rawData = {!! json_encode($grafik_data) !!};
        
        // Ambil label tanggal unik
        const labels = [...new Set(rawData.map(item => {
            const d = new Date(item.tanggal);
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        }))];

        // Pemetaan data yang presisi agar sinkron dengan indeks sumbu X Chart.js tanpa eror
        const dataPertalite = labels.map(label => {
            const match = rawData.find(item => {
                const d = new Date(item.tanggal);
                return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }) === label && item.jenis_bbm.toLowerCase() === 'pertalite';
            });
            return match ? parseFloat(match.total) : 0;
        });

        const dataSolar = labels.map(label => {
            const match = rawData.find(item => {
                const d = new Date(item.tanggal);
                return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }) === label && (item.jenis_bbm.toLowerCase() === 'solar' || item.jenis_bbm.toLowerCase() === 'biosolar');
            });
            return match ? parseFloat(match.total) : 0;
        });

        new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Pertalite',
                        data: dataPertalite,
                        borderColor: '#e11d48', // Rose-600
                        backgroundColor: 'rgba(225, 29, 72, 0.05)',
                        borderWidth: 4,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 8
                    },
                    {
                        label: 'Solar',
                        data: dataSolar,
                        borderColor: '#4f46e5', // Indigo-600
                        backgroundColor: 'rgba(79, 70, 229, 0.05)',
                        borderWidth: 4,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 11, weight: 'bold', family: 'Inter' }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#0f172a',
                        titleFont: { size: 13, weight: 'bold' },
                        bodyFont: { size: 13, weight: 'bold' },
                        padding: 15,
                        cornerRadius: 12,
                        callbacks: {
                            label: (context) => ` ${context.dataset.label}: ${Math.abs(context.parsed.y).toLocaleString('id-ID')} Liter`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.02)', drawBorder: false },
                        ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' }
                    }
                }
            }
        });
    });

    // Refresh halaman setiap 30 detik untuk memastikan data tetap realtime
    setInterval(function(){
       window.location.reload();
    }, 30000);
</script>
@endsection