@extends('layouts.app')

@section('content')
{{-- KUNCI: Menggunakan h-screen dan overflow-hidden agar halaman terkunci pas 1 frame layar --}}
<div class="sibbm-wrap w-full px-6 py-3 flex flex-col gap-3 italic text-sm h-[calc(100vh-4rem)] overflow-hidden">

    {{-- ===================== HEADER BANNER (Ramping & Ringkas) ===================== --}}
    <div class="relative bg-gradient-to-r from-slate-950 via-[#000044] to-[#000066] rounded-[1.5rem] p-4 shadow-md overflow-hidden text-white flex flex-col sm:flex-row justify-between items-center border-b-4 border-indigo-900/30 gap-2 w-full flex-shrink-0">
        <div class="absolute top-0 right-0 w-32 h-full bg-white/5 blur-[50px] rounded-full -translate-y-1/2 translate-x-1/4"></div>
        <div class="relative z-10 flex items-center gap-3">
            <div class="bg-white/10 p-2.5 rounded-xl backdrop-blur-xl border border-white/20 text-white text-center">
                <i class="fas fa-chart-pie text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl md:text-2xl font-black uppercase tracking-tighter leading-none text-white italic">Status Stok &amp; Analitik BBM</h1>
                <div class="flex items-center gap-1 mt-1">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                    <p class="text-blue-100 text-[9px] font-black uppercase tracking-[0.2em] opacity-80">Pembaruan Real-time &bull; Satbek Lanal Banten</p>
                </div>
            </div>
        </div>
        <div class="relative z-10 bg-white/5 backdrop-blur-xl px-4 py-1.5 rounded-lg border border-white/10 text-center min-w-[100px] shadow-inner">
            <p class="text-[8px] font-black uppercase tracking-widest opacity-60 mb-0.5">Total Komoditas</p>
            <p class="text-xl font-black leading-none italic text-white">{{ $stok->count() }}</p>
        </div>
    </div>

    {{-- Alert System (Tipis & Efisien) --}}
    @if(session('success') || session('error'))
    <div class="flex-shrink-0">
        @if(session('success'))
        <div class="bg-emerald-600 text-white p-2.5 rounded-lg shadow-md font-black text-[11px] uppercase tracking-wider">
            <i class="fas fa-check-circle mr-1.5"></i> {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="bg-rose-600 text-white p-2.5 rounded-lg shadow-md font-black text-[11px] uppercase tracking-wider">
            <i class="fas fa-exclamation-triangle mr-1.5"></i> {{ session('error') }}
        </div>
        @endif
    </div>
    @endif

    {{-- ===================== METRIC CARDS (Rapi & Padat) ===================== --}}
    @php
        $totalMasuk  = $stok->sum('masuk_bulan_ini');
        $totalKeluar = $stok->sum('keluar_bulan_ini');
        $totalSaldo  = $stok->sum('sisa_stok_saat_ini');
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 w-full flex-shrink-0">
        <div class="bg-white border-2 border-slate-100 shadow-sm rounded-xl p-3.5 flex flex-col">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Total Komoditas</span>
            <span class="text-2xl font-black text-slate-800 tabular-nums leading-tight">{{ $stok->count() }}</span>
        </div>
        <div class="bg-white border-2 border-slate-100 shadow-sm rounded-xl p-3.5 flex flex-col">
            <span class="text-[10px] font-black uppercase text-emerald-600 tracking-wider">Total Masuk Bulan Ini</span>
            <span class="text-2xl font-black text-emerald-600 tabular-nums leading-tight">+{{ number_format($totalMasuk) }} <small class="text-xs font-normal text-slate-400">L</small></span>
        </div>
        <div class="bg-white border-2 border-slate-100 shadow-sm rounded-xl p-3.5 flex flex-col">
            <span class="text-[10px] font-black uppercase text-rose-600 tracking-wider">Total Keluar Bulan Ini</span>
            <span class="text-2xl font-black text-rose-600 tabular-nums leading-tight">&minus;{{ number_format(abs($totalKeluar)) }} <small class="text-xs font-normal text-slate-400">L</small></span>
        </div>
        <div class="bg-white border-2 border-slate-100 shadow-sm rounded-xl p-3.5 flex flex-col">
            <span class="text-[10px] font-black uppercase text-blue-700 tracking-wider">Saldo Akhir Total</span>
            <span class="text-2xl font-black text-blue-800 tabular-nums leading-tight">{{ number_format($totalSaldo) }} <small class="text-xs font-normal text-slate-400">L</small></span>
        </div>
    </div>

    {{-- ===================== TAB NAVIGATION ===================== --}}
    <div class="flex gap-2 border-b-2 border-slate-100 pb-0.5 w-full flex-shrink-0">
        <button class="sibbm-tab flex items-center gap-1.5 px-4 py-2 rounded-lg font-black text-[11px] uppercase tracking-wider border-2 border-slate-200 text-slate-500 bg-white hover:bg-slate-50 transition-all shadow-sm aria-selected:bg-indigo-50 aria-selected:border-indigo-500 aria-selected:text-indigo-700" data-tab="tabel" role="tab" aria-selected="true">
            <i class="fas fa-table"></i> Tabel Rekap
        </button>
        <button class="sibbm-tab flex items-center gap-1.5 px-4 py-2 rounded-lg font-black text-[11px] uppercase tracking-wider border-2 border-slate-200 text-slate-500 bg-white hover:bg-slate-50 transition-all shadow-sm aria-selected:bg-indigo-50 aria-selected:border-indigo-500 aria-selected:text-indigo-700" data-tab="chart" role="tab" aria-selected="false">
            <i class="fas fa-chart-bar"></i> Grafik Perbandingan Stok
        </button>
        <button class="sibbm-tab flex items-center gap-1.5 px-4 py-2 rounded-lg font-black text-[11px] uppercase tracking-wider border-2 border-slate-200 text-slate-500 bg-white hover:bg-slate-50 transition-all shadow-sm aria-selected:bg-indigo-50 aria-selected:border-indigo-500 aria-selected:text-indigo-700" data-tab="trend" role="tab" aria-selected="false">
            <i class="fas fa-chart-line"></i> Tren Bulanan (12 Bulan)
        </button>
    </div>

    {{-- ===================== AREA KONTEN UTAMA (FLEX-1 & SCROLLABLE INTERNAL KALO OVERFLOW) ===================== --}}
    <div class="flex-1 overflow-y-auto scrollbar-hide w-full pb-2">

        {{-- ===================== TAB 1: TABEL REKAP ===================== --}}
        <div id="tab-tabel" class="sibbm-tabcontent w-full block">
            <div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden w-full">
                <table class="w-full border-separate border-spacing-0 text-left">
                    <thead>
                        <tr class="bg-gradient-to-r from-indigo-700 via-blue-600 to-indigo-800 text-white text-center">
                            <th class="px-3 py-3 text-[11px] font-black uppercase tracking-wider border-b border-white/10 w-12 italic">No</th>
                            <th class="px-4 py-3 text-[11px] font-black uppercase tracking-wider border-b border-white/10 text-left italic">Komoditas</th>
                            <th class="px-4 py-3 text-[11px] font-black uppercase tracking-wider border-b border-white/10 bg-indigo-800/30 italic">Stok Awal</th>
                            <th class="px-4 py-3 text-[11px] font-black uppercase tracking-wider border-b border-white/10 text-emerald-300 italic">Masuk (+)</th>
                            <th class="px-4 py-3 text-[11px] font-black uppercase tracking-wider border-b border-white/10 text-rose-300 italic">Keluar (&minus;)</th>
                            <th class="px-4 py-3 text-[11px] font-black uppercase tracking-wider border-b border-white/10 bg-blue-950/30 italic">Saldo Akhir</th>
                            <th class="px-3 py-3 text-[11px] font-black uppercase tracking-wider border-b border-white/10 w-20 italic">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm font-black text-slate-800 bg-white">
                        @forelse ($stok as $item)
                            @php
                                $stok_awal   = $item->sisa_stok_saat_ini - ($item->masuk_bulan_ini ?? 0) + abs($item->keluar_bulan_ini ?? 0);
                                $jenisLower  = strtolower($item->jenis_bbm);

                                if (str_contains($jenisLower, 'pertalite')) {
                                    $badgeCls = 'border-emerald-500 text-emerald-700 bg-emerald-50';
                                } elseif (str_contains($jenisLower, 'solar') || str_contains($jenisLower, 'biosolar')) {
                                    $badgeCls = 'border-orange-500 text-orange-700 bg-orange-50';
                                } else {
                                    $badgeCls = 'border-indigo-600 text-indigo-700 bg-indigo-50';
                                }
                            @endphp
                            <tr class="hover:bg-indigo-50/40 transition-all duration-150 text-center">
                                <td class="px-3 py-3.5 font-black text-black border-r border-slate-50 italic text-base">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3.5 border-r border-slate-50 text-left">
                                    <span class="inline-block px-3 py-1 rounded-lg text-[10px] font-black uppercase border-2 tracking-wide {{ $badgeCls }}">{{ $item->jenis_bbm }}</span>
                                </td>
                                <td class="px-4 py-3.5 font-black text-slate-600 text-lg tabular-nums border-r border-slate-50 bg-slate-50/30">
                                    {{ number_format($stok_awal) }} <span class="text-xs font-bold text-slate-400">L</span>
                                </td>
                                <td class="px-4 py-3.5 font-black text-emerald-600 text-lg tabular-nums border-r border-slate-50">
                                    +{{ number_format($item->masuk_bulan_ini ?? 0) }} <span class="text-xs font-bold opacity-50">L</span>
                                </td>
                                <td class="px-4 py-3.5 font-black text-rose-600 text-lg tabular-nums border-r border-slate-50">
                                    &minus;{{ number_format(abs($item->keluar_bulan_ini ?? 0)) }} <span class="text-xs font-bold opacity-50">L</span>
                                </td>
                                <td class="px-4 py-3.5 font-black text-blue-900 bg-blue-50/50 text-xl tracking-tight tabular-nums border-r border-slate-50 shadow-inner">
                                    {{ number_format($item->sisa_stok_saat_ini) }} <span class="text-xs font-black text-slate-400 lowercase">ltr/btl</span>
                                </td>
                                <td class="px-3 py-3.5 text-center">
                                    {{-- AKSI MURNI HAPUS (Sesuai Logika Real Akuntansi Logistik) --}}
                                    <form action="{{ route('data-bbm.destroy', $item->id_stok) }}" method="POST" onsubmit="return confirm('Hapus permanen data {{ $item->jenis_bbm }}? Tindakan ini akan mengosongkan log saldo.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-950 transform hover:scale-125 transition-all" title="Hapus Permanen">
                                            <i class="fas fa-trash-alt text-base"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-black font-black uppercase text-base opacity-20">Data inventaris kosong</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-3 bg-indigo-50 rounded-xl border-l-4 border-indigo-600 text-[10px] font-bold text-indigo-700 uppercase tracking-wider flex items-center gap-2 shadow-sm mt-2 w-full">
                <i class="fas fa-info-circle text-xs text-indigo-600"></i>
                <div>Rumus: <strong>Stok Awal = Saldo Akhir &minus; Masuk + Keluar</strong>. Histori tercatat pada database Buku Besar SI-BBM Satbek Lanal Banten.</div>
            </div>
        </div>

        {{-- ===================== TAB 2: GRAFIK STOK ===================== --}}
        <div id="tab-chart" class="sibbm-tabcontent w-full hidden">
            <div class="w-full bg-white p-4 rounded-xl shadow-md border border-slate-200">
                <div class="flex items-center gap-2 mb-2 mx-1">
                    <i class="fas fa-chart-bar text-indigo-600 text-base"></i>
                    <p class="text-sm font-black uppercase text-slate-800 tracking-wider">Perbandingan Komposisi Stok per Komoditas (Liter)</p>
                </div>
                <div class="relative w-full h-[250px]"> {{-- Tinggi disesuaikan biar pas frame monitor --}}
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>

        {{-- ===================== TAB 3: TREN BULANAN ===================== --}}
        <div id="tab-trend" class="sibbm-tabcontent w-full hidden">
            <div class="w-full bg-white p-4 rounded-xl shadow-md border border-slate-200">
                <div class="flex items-center gap-2 mb-2 mx-1">
                    <i class="fas fa-chart-line text-indigo-600 text-base"></i>
                    <p class="text-sm font-black uppercase text-slate-800 tracking-wider">Tren Grafik Distribusi Logistik &mdash; Tahun Berjalan</p>
                </div>
                <div class="relative w-full h-[250px]"> {{-- Tinggi disesuaikan biar pas frame monitor --}}
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ===================== EMBED JAVASCRIPT OBJECTS ===================== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const sibbmData = {
        labels: [ @foreach($stok as $item) "{{ $item->jenis_bbm }}", @endforeach ],
        stokAwal: [ @foreach($stok as $item) {{ $item->sisa_stok_saat_ini - ($item->masuk_bulan_ini ?? 0) + abs($item->keluar_bulan_ini ?? 0) }}, @endforeach ],
        masuk: [ @foreach($stok as $item) {{ $item->masuk_bulan_ini ?? 0 }}, @endforeach ],
        keluar: [ @foreach($stok as $item) {{ abs($item->keluar_bulan_ini ?? 0) }}, @endforeach ],
        saldo: [ @foreach($stok as $item) {{ $item->sisa_stok_saat_ini }}, @endforeach ]
    };

    const sibbmTren = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        pemasukan: @json($chart_masuk),
        pemakaian: @json($chart_keluar)
    };
</script>

<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .tabular-nums { font-variant-numeric: tabular-nums; }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    'use strict';

    let barChartInst = null;
    let lineChartInst = null;

    /* Tab Switcher Logic */
    document.querySelectorAll('.sibbm-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = btn.dataset.tab;

            document.querySelectorAll('.sibbm-tab').forEach(function (b) { b.setAttribute('aria-selected', 'false'); });
            document.querySelectorAll('.sibbm-tabcontent').forEach(function (c) {
                c.classList.add('hidden');
                c.classList.remove('block');
            });

            btn.setAttribute('aria-selected', 'true');
            const targetContent = document.getElementById('tab-' + target);
            targetContent.classList.remove('hidden');
            targetContent.classList.add('block');

            if (target === 'chart' && !barChartInst) { barChartInst = initBarChart(); }
            if (target === 'trend' && !lineChartInst) { lineChartInst = initLineChart(); }
        });
    });

    function initBarChart() {
        const ctx = document.getElementById('barChart');
        if (!ctx) return null;
        return new Chart(ctx, {
            type: 'bar',
            data: {
                labels: sibbmData.labels,
                datasets: [
                    { label: 'Stok Awal', data: sibbmData.stokAwal, backgroundColor: '#85B7EB', borderRadius: 4 },
                    { label: 'Masuk (+)', data: sibbmData.masuk, backgroundColor: '#10b981', borderRadius: 4 },
                    { label: 'Keluar (-)', data: sibbmData.keluar, backgroundColor: '#f43f5e', borderRadius: 4 },
                    { label: 'Saldo Akhir', data: sibbmData.saldo, backgroundColor: '#378ADD', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', labels: { font: { size: 12, weight: 'bold' } } } },
                scales: {
                    x: { ticks: { font: { size: 12, weight: 'bold' }, color: '#0f172a' } },
                    y: { beginAtZero: true, ticks: { font: { size: 11, weight: 'bold' } } }
                }
            }
        });
    }

    function initLineChart() {
        const ctx = document.getElementById('lineChart');
        if (!ctx) return null;
        return new Chart(ctx, {
            type: 'line',
            data: {
                labels: sibbmTren.labels,
                datasets: [
                    { label: 'Tren Pemasukan', data: sibbmTren.pemasukan, borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.03)', tension: 0.3, fill: true, borderWidth: 3, pointRadius: 4 },
                    { label: 'Tren Pemakaian', data: sibbmTren.pemakaian, borderColor: '#f43f5e', backgroundColor: 'rgba(244,63,94,0.03)', tension: 0.3, fill: true, borderWidth: 3, pointRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', labels: { font: { size: 12, weight: 'bold' } } } },
                scales: {
                    x: { ticks: { font: { size: 12, weight: 'bold' }, color: '#0f172a' } },
                    y: { ticks: { font: { size: 11, weight: 'bold' } } }
                }
            }
        });
    }
});
</script>
@endsection