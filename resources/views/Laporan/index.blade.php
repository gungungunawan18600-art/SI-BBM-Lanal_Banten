@extends('layouts.app')    

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .tabular-nums { font-variant-numeric: tabular-nums; }
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .smooth-entry { animation: slideUp 0.6s ease-out forwards; }
    .card-solid { background-color: #ffffff; border: 2px solid #cbd5e1; border-radius: 2rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    tbody tr:nth-child(even) { background-color: #f8fafc; }
    tbody tr:hover { background-color: #e2e8f0 !important; }
    
    {{-- UBAH: Setelan background gelap taktis agar sama persis dengan master app layout --}}
    #loading-overlay { position: fixed; inset: 0; background: rgba(2, 6, 23, 0.9); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 9999; display: none; align-items: center; justify-content: center; }
    
    @keyframes logoShimmer {
        0%, 100% { filter: drop-shadow(0 0 15px rgba(79,70,229,0.4)) brightness(1); }
        50% { filter: drop-shadow(0 0 30px rgba(245,158,11,0.8)) brightness(1.2); }
    }
    .animate-shimmer { animation: logoShimmer 2s ease-in-out infinite; }
</style>

{{-- 📥 UBAH TOTAL: Komponen Loading Bawaan Menjadi Logo Kebanggaan Lanal Banten Berdenyut --}}
<div id="loading-overlay">
    <div class="flex flex-col items-center gap-6 text-center">
        {{-- Area Efek Radar --}}
        <div class="relative flex items-center justify-center w-36 h-36">
            <div class="absolute inset-0 rounded-full border-2 border-indigo-500/40 animate-ping duration-1000"></div>
            <div class="absolute inset-4 rounded-full border border-amber-500/30 animate-ping duration-750"></div>
            <div class="absolute inset-2 rounded-full border-4 border-dashed border-indigo-600/40 animate-[spin_20s_linear_infinite]"></div>
            
            {{-- Source image disamakan langsung dengan logo web abang --}}
            <img class="relative z-10 w-24 h-24 object-contain drop-shadow-[0_0_20px_rgba(79,70,229,0.6)] animate-shimmer" 
                 src="{{ asset('images/logo_lanal.png') }}" 
                 alt="Loading Lanal Banten">
        </div>

        {{-- Teks Komando --}}
        <div class="space-y-1.5">
            <p class="text-sm font-black uppercase tracking-[0.35em] text-white italic drop-shadow-md">
                PANGKALAN TNI AL BANTEN
            </p>
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-amber-400/90 italic flex items-center justify-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-ping"></span>
                REKAPITULASI DATA LOGISTIK...
            </p>
        </div>
    </div>
</div>

<div class="p-6 space-y-8 italic pb-24 smooth-entry">

    {{-- 1. HEADER SOLID --}}
    <div class="bg-indigo-950 rounded-[2rem] p-10 shadow-2xl text-white flex flex-col md:flex-row justify-between items-center gap-6 border-b-8 border-indigo-800">
        <div class="flex items-center gap-6">
            <div class="bg-indigo-800 p-5 rounded-3xl border-2 border-indigo-400 shadow-lg">
                <i class="fas fa-file-contract text-3xl text-white"></i>
            </div>
            <div>
                <h1 class="text-3xl font-black uppercase tracking-tighter leading-none italic">Rekapitulasi BMP</h1>
                <p class="text-indigo-300 text-[11px] font-black uppercase tracking-[0.3em] mt-3">Satuan Logistik Lanal Banten</p>
            </div>
        </div>
        
        <div class="flex flex-wrap items-center gap-4">
            @php 
                $routePdf = 'laporan.pdf';
                if($filter == 'mingguan') $routePdf = 'laporan.mingguan-pdf';
                if($filter == 'bulanan') $routePdf = 'laporan.bulanan-pdf';
            @endphp
            <a href="{{ route($routePdf, ['jenis' => $jenis, 'tgl_mulai' => $tgl_mulai, 'tgl_selesai' => $tgl_selesai]) }}" 
               target="_blank" 
               class="bg-white text-indigo-950 hover:bg-slate-200 px-8 py-4 rounded-2xl text-xs font-black uppercase transition-all shadow-xl flex items-center gap-3 border-2 border-white">
                <i class="fas fa-print"></i> PRINT PDF
            </a>
        </div>
    </div>

    {{-- 2. FILTER DINAMIS --}}
    <div class="card-solid p-8">
        <form id="filterForm" action="{{ route('laporan.index') }}" method="GET" class="flex flex-col lg:flex-row items-end gap-8">
            <div class="flex flex-col gap-3 w-full lg:w-auto">
                <label class="text-[11px] font-black text-slate-600 uppercase tracking-widest ml-1 italic">Mode Filter</label>
                <div class="flex bg-slate-200 p-1.5 rounded-2xl border-2 border-slate-300">
                    @foreach(['harian', 'mingguan', 'bulanan'] as $f)
                    <button type="button" onclick="submitPeriod('{{ $f }}')"
                            class="flex-1 px-8 py-3 rounded-xl text-[10px] font-black uppercase transition-all {{ $filter == $f ? 'bg-indigo-900 text-white shadow-lg scale-105' : 'text-slate-600 hover:bg-slate-300' }}">
                        {{ $f }}
                    </button>
                    @endforeach
                    <input type="hidden" name="filter" id="filterInput" value="{{ $filter }}">
                </div>
            </div>

            <div class="flex flex-wrap items-end gap-6 w-full lg:flex-1">
                <div class="flex flex-col gap-3 flex-1 min-w-[200px]">
                    <label class="text-[11px] font-black text-slate-600 uppercase tracking-widest ml-1 italic">Komoditas BBM</label>
                    <select name="jenis" onchange="autoSubmit()"
                            class="bg-white border-2 border-slate-300 rounded-2xl px-6 py-4 font-black text-xs text-slate-900 focus:border-indigo-600 outline-none w-full italic appearance-none uppercase shadow-sm">
                        @foreach($list_bbm as $b)
                            <option value="{{ $b->nama_bbm }}" {{ $jenis == $b->nama_bbm ? 'selected' : '' }}>{{ $b->nama_bbm }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-3">
                    <label class="text-[11px] font-black text-slate-600 uppercase tracking-widest ml-1 italic">Rentang Waktu</label>
                    <div class="flex items-center gap-3 bg-white p-2 rounded-2xl border-2 border-slate-300 shadow-sm">
                        <input type="date" name="tgl_mulai" id="tgl_mulai" value="{{ $tgl_mulai }}" onchange="autoSubmit()"
                               class="bg-transparent border-none font-black text-xs text-slate-900 focus:ring-0">
                        <span class="text-slate-400 font-black">S/D</span>
                        <input type="date" name="tgl_selesai" id="tgl_selesai" value="{{ $tgl_selesai }}" onchange="autoSubmit()"
                               class="bg-transparent border-none font-black text-xs text-slate-900 focus:ring-0">
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- 3. TABEL DATA --}}
    <div class="card-solid overflow-hidden w-full border-2 border-slate-400">
        <div class="p-8 bg-slate-900 border-b-4 border-indigo-700 flex justify-between items-center">
            <h3 class="font-black uppercase italic text-sm tracking-widest text-white">Detail Realisasi BBM</h3>
            <span class="px-6 py-2 bg-indigo-700 text-white rounded-xl text-xs font-black uppercase italic shadow-lg">
                Total: {{ count($dataRaw) }} Record
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-center border-collapse">
                <thead>
                    <tr class="bg-slate-200 border-b-2 border-slate-400">
                        <th class="py-6 px-6 text-[11px] font-black uppercase text-slate-800 border-r border-slate-300">Waktu</th>
                        <th class="py-6 px-6 text-[11px] font-black uppercase text-slate-800 text-left border-r border-slate-300">Unit / Randis</th>
                        <th class="py-6 px-6 text-[11px] font-black uppercase text-slate-800 border-r border-slate-300">No. Lambung</th>
                        <th class="py-6 px-6 text-[11px] font-black uppercase text-slate-800 text-left border-r border-slate-300">Kegiatan</th>
                        <th class="py-6 px-8 text-[11px] font-black uppercase text-indigo-950 text-right pr-12">Volume (L)</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-slate-200">
                    @forelse($dataRaw as $data)
                    <tr class="transition-colors duration-200">
                        <td class="py-6 px-6 font-black text-xs text-slate-900 border-r border-slate-200">{{ date('d/m/y H:i', strtotime($data->waktu)) }}</td>
                        <td class="py-6 text-left px-6 font-black text-slate-900 uppercase italic text-[11px] border-r border-slate-200 leading-tight">
                            {{ $data->alt_nama ?? 'UNIT LUAR DINAS' }}
                            <br><span class="text-[9px] text-indigo-600 font-bold tracking-widest underline">{{ $data->nama_peminta }}</span>
                        </td>
                        <td class="py-6 px-6 border-r border-slate-200">
                            <span class="text-[11px] font-black text-white bg-indigo-900 px-5 py-2 rounded-xl uppercase italic shadow-md inline-block min-w-[120px]">
                                @if($data->alt_nomor)
                                    {{ $data->alt_nomor }}
                                @else
                                    {{ $data->alt_nomor_manual ?: 'NON-DINAS' }}
                                @endif
                            </span>
                        </td>
                        <td class="py-6 text-left px-6 text-[10px] font-black text-slate-700 uppercase italic border-r border-slate-200 leading-tight">
                            {{ $data->kegiatan ?? '-' }}
                        </td>
                        <td class="py-6 px-8 text-3xl font-black text-slate-950 tabular-nums text-right pr-12">
                            {{ number_format(abs($data->volume)) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-32 text-slate-400 font-black uppercase text-2xl italic text-center opacity-40">Data Tidak Tersedia</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 4. GRAFIK --}}
    <div class="card-solid p-10 border-2 border-slate-400">
        <div class="flex items-center justify-between mb-12 border-b-2 border-slate-200 pb-8">
            <h3 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter">Statistik Penggunaan</h3>
            <div class="bg-indigo-950 px-8 py-4 rounded-2xl border-b-4 border-indigo-700 text-white shadow-xl">
                <span class="text-xs font-black uppercase italic tracking-widest">{{ strtoupper($jenis) }}</span>
            </div>
        </div>
        <div class="h-[400px] w-full">
            <canvas id="usageChart"></canvas>
        </div>
    </div>
</div>

<script>
    function autoSubmit() {
        document.getElementById('loading-overlay').style.display = 'flex';
        document.getElementById('filterForm').submit();
    }

    // Ubah: Ditambahkan trigger flex agar layout logo lanal banten muncul proporsional
    function submitPeriod(period) {
        document.getElementById('loading-overlay').style.display = 'flex';
        document.getElementById('filterInput').value = period;
        
        const form = document.getElementById('filterForm');
        const inputMode = document.createElement('input');
        inputMode.type = 'hidden';
        inputMode.name = 'mode_filter';
        inputMode.value = 'true';
        form.appendChild(inputMode);
        
        form.submit();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('usageChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Volume (L)',
                    data: {!! json_encode($chartValues) !!},
                    borderColor: '#1e1b4b',
                    borderWidth: 8,
                    backgroundColor: 'rgba(79, 70, 229, 0.15)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#1e1b4b',
                    pointRadius: 7
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });
    });
</script>
@endsection