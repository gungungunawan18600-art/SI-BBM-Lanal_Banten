@extends('layouts.app')

@section('content')
<div class="p-2 space-y-4 animate-fade-in text-sm pb-8 w-full px-4">

    {{-- BANNER HEADER --}}
    <div class="relative bg-gradient-to-r from-slate-950 via-[#000044] to-[#000066] rounded-[1.8rem] p-5 shadow-lg overflow-hidden text-white flex justify-between items-center border-b-4 border-indigo-900/30">
        <div class="absolute top-0 right-0 w-48 h-full bg-white/5 blur-[80px] rounded-full -translate-y-1/2 translate-x-1/4"></div>
        <div class="relative z-10 flex items-center gap-4">
            <div class="bg-white/10 p-3 rounded-2xl backdrop-blur-xl border border-white/20 text-white text-center">
                <i class="fas fa-gas-pump text-2xl"></i>
            </div>
            <div>
                <h1 class="text-xl md:text-2xl font-black uppercase tracking-tighter leading-none">Database Pemakaian BBM</h1>
                <div class="flex items-center gap-1.5 mt-1">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span> 
                    <p class="text-blue-100 text-[9px] font-black uppercase tracking-[0.2em] opacity-80">Realisasi Distribusi • Lanal Banten</p>
                </div>
            </div>
        </div>
        <div class="relative z-10 bg-white/5 backdrop-blur-xl px-5 py-2.5 rounded-xl border border-white/10 text-center min-w-[100px] shadow-inner">
            <p class="text-[8px] font-black uppercase tracking-widest opacity-60 mb-0.5">Total Record</p>
            <p class="text-xl font-black leading-none">{{ $pemakaian->total() }}</p>
        </div>
    </div>
        {{-- SEARCH BAR - POSISI KIRI --}}
        <div class="flex items-center gap-4 mb-6 px-2">
            <form id="searchForm" action="{{ route('pemakaian-bbm.index') }}" method="GET" class="relative w-full max-w-sm group">
                <input type="text" 
                    name="search" 
                    id="searchInput" 
                    value="{{ request('search') }}" 
                    placeholder="Cari Peminta, Unit, atau Kendaraan..." 
                    class="w-full pl-12 pr-10 py-3 rounded-2xl border border-slate-300 bg-white/50 backdrop-blur-sm focus:bg-white focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none text-xs font-bold uppercase transition-all duration-300 shadow-sm group-hover:border-indigo-300"
                    autocomplete="off">
                
                <div class="absolute left-4 top-3.5 text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                    <i class="fas fa-search"></i>
                </div>

                @if(request('search'))
                    <a href="{{ route('pemakaian-bbm.index') }}" class="absolute right-4 top-3.5 text-slate-400 hover:text-rose-500 transition-colors">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>

            @if(request('search'))
                <div class="text-[10px] font-black uppercase text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-full border border-indigo-100 animate-fade-in">
                    Hasil: "{{ request('search') }}"
                </div>
            @endif
        </div>

    {{-- TABEL UTAMA --}}
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden w-full">
        <div class="overflow-x-auto scrollbar-hide">
            <table class="w-full border-separate border-spacing-0 text-left">
                <thead>
                    <tr class="bg-gradient-to-r from-indigo-700 via-blue-600 to-indigo-800 text-white text-center">
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase tracking-wider border-b border-white/10 w-12">No</th>
                        <th class="px-4 py-3.5 text-[11px] font-black uppercase tracking-wider border-b border-white/10 w-40">Waktu Keluar</th>
                        <th class="px-4 py-3.5 text-[11px] font-black uppercase tracking-wider border-b border-white/10 text-left">Nama Peminta</th>
                        <th class="px-4 py-3.5 text-[11px] font-black uppercase tracking-wider border-b border-white/10 text-left">Nama Unit</th>
                        <th class="px-4 py-3.5 text-[11px] font-black uppercase tracking-wider border-b border-white/10">No. Kendaraan</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase tracking-wider border-b border-white/10">Status</th>
                        <th class="px-4 py-3.5 text-[11px] font-black uppercase tracking-wider border-b border-white/10">Jenis Logistik</th>
                        <th class="px-4 py-3.5 text-[11px] font-black uppercase tracking-wider border-b border-white/10">Vol (L)</th>
                        <th class="px-4 py-3.5 text-[11px] font-black uppercase tracking-wider border-b border-white/10 text-left">Kegiatan</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase tracking-wider border-b border-white/10 w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-[13px] font-bold text-slate-800 bg-white">
                    @forelse($pemakaian as $item)
                    <tr class="hover:bg-indigo-50/40 transition-all duration-200 text-center group">
                        <td class="px-3 py-3.5 font-black text-black border-r border-slate-50 italic text-base">
                            {{ ($pemakaian->currentPage() - 1) * $pemakaian->perPage() + $loop->iteration }}
                        </td>
                        
                        <td class="px-4 py-3.5 text-slate-600 tabular-nums border-r border-slate-50">
                            {{ \Carbon\Carbon::parse($item->waktu)->format('d/m/y • H:i') }}
                        </td>
                        
                        <td class="px-4 py-3.5 font-black text-black uppercase border-r border-slate-50 text-left tracking-tight">
                            {{ $item->nama_peminta ?? '-' }}
                        </td>

                        <td class="px-4 py-3.5 text-slate-700 uppercase italic border-r border-slate-50 text-left">
                            {{ $item->nama_unit_dinas ?? 'Unit Luar' }}
                        </td>

                        <td class="px-4 py-3.5 font-black text-blue-800 uppercase tracking-tighter text-[15px] border-r border-slate-50">
                            {{ $item->nomor_lambung_dinas ?? $item->plat_manual ?? '-' }}
                        </td>

                        <td class="px-3 py-3.5 border-r border-slate-50">
                            <span class="inline-block px-2.5 py-1 {{ $item->nama_unit_dinas ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-rose-50 text-rose-700 border-rose-200' }} text-[9px] rounded-lg font-black uppercase border shadow-sm">
                                {{ $item->nama_unit_dinas ? 'Dinas' : 'Luar' }}
                            </span>
                        </td>

                        <td class="px-4 py-3.5 border-r border-slate-50">
                            @php
                                $jenisLower = strtolower($item->jenis_bbm);
                                if (str_contains($jenisLower, 'pertalite')) {
                                    $badgeClass = 'border-emerald-500 text-emerald-700 bg-emerald-50';
                                } elseif (str_contains($jenisLower, 'solar') || str_contains($jenisLower, 'biosolar')) {
                                    $badgeClass = 'border-orange-500 text-orange-700 bg-orange-50';
                                } else {
                                    $badgeClass = 'border-indigo-600 text-indigo-700 bg-indigo-50';
                                }
                            @endphp
                            <span class="inline-block px-3 py-1 rounded-lg text-[10px] font-black uppercase border-2 {{ $badgeClass }}">
                                {{ str_replace('_', ' ', $item->jenis_bbm) }}
                            </span>
                        </td>

                        <td class="px-4 py-3.5 font-black text-black text-lg tracking-tighter tabular-nums border-r border-slate-50">
                            {{ number_format(abs($item->volume ?? 0)) }} <span class="text-[9px] text-slate-400 font-normal">L</span>
                        </td>

                        <td class="px-4 py-3.5 text-left border-r border-slate-50 whitespace-normal max-w-xs break-words">
                            <p class="font-medium text-slate-600 uppercase italic leading-tight text-xs">
                                {{ $item->kegiatan ?? '-' }}
                            </p>
                        </td>

                        <td class="px-3 py-3.5 text-center">
                            <form action="{{ route('pemakaian-bbm.destroy', $item->id_pemakaian) }}" method="POST" onsubmit="return confirm('Hapus record? Stok kembali otomatis.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-900 transform hover:scale-125 transition-all">
                                    <i class="fas fa-trash-alt text-base"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="py-16 text-center font-black text-black uppercase italic text-xl opacity-20 tracking-widest">Data Record Kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION INTERFACE (10 ENTRIES) --}}
        <div class="p-4 flex flex-col sm:flex-row items-center justify-between bg-white border-t border-slate-100 gap-3">
            <div class="flex items-center gap-3">
                <div class="bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-wider border border-indigo-100">
                    Menampilkan {{ $pemakaian->firstItem() ?? 0 }} - {{ $pemakaian->lastItem() ?? 0 }} dari {{ $pemakaian->total() }} Records
                </div>
            </div>

            <nav class="flex items-center gap-1.5">
                @if ($pemakaian->onFirstPage())
                    <span class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-slate-50 text-slate-300 cursor-not-allowed"><i class="fas fa-chevron-left"></i></span>
                @else
                    <a href="{{ $pemakaian->previousPageUrl() }}" class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-white border border-slate-200 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm active:scale-90"><i class="fas fa-chevron-left"></i></a>
                @endif

                <div class="flex items-center gap-1">
                    @foreach ($pemakaian->getUrlRange(max(1, $pemakaian->currentPage() - 2), min($pemakaian->lastPage(), $pemakaian->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" class="w-8 h-8 text-xs flex items-center justify-center rounded-lg {{ $page == $pemakaian->currentPage() ? 'bg-indigo-600 text-white font-black shadow-md' : 'bg-white border border-slate-200 text-slate-500 font-bold hover:border-indigo-600 hover:text-indigo-600' }} transition-all">
                            {{ $page }}
                        </a>
                    @endforeach
                </div>

                @if ($pemakaian->hasMorePages())
                    <a href="{{ $pemakaian->nextPageUrl() }}" class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-white border border-slate-200 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm active:scale-90"><i class="fas fa-chevron-right"></i></a>
                @else
                    <span class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-slate-50 text-slate-300 cursor-not-allowed"><i class="fas fa-chevron-right"></i></span>
                @endif
            </nav>

            <div class="hidden sm:flex items-center gap-1.5">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Halaman</p>
                <span class="bg-slate-100 px-2.5 py-0.5 rounded-md font-black text-indigo-700 text-[11px]">{{ $pemakaian->currentPage() }} / {{ $pemakaian->lastPage() }}</span>
            </div>
        </div>

    </div>
</div>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .tabular-nums { font-variant-numeric: tabular-nums; }
</style>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchForm');
        
        if (searchInput && searchForm) {
            let typingTimer;
            
            searchInput.addEventListener('input', function () {
                console.log("Mengetik: " + this.value); // Debug: buka Inspect > Console untuk melihat ini
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function () {
                    searchForm.submit();
                }, 600); 
            });
        }
    });
</script>