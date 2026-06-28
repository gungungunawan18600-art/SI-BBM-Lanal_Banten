@extends('layouts.app')

@section('content')
<div class="animate-fade-in space-y-6 pb-10 w-full px-4 text-sm">

    {{-- 1. HEADER BANNER - NAVY FULL SCREEN --}}
    <div class="bg-gradient-to-r from-slate-950 via-[#000044] to-[#000066] rounded-[2rem] shadow-xl relative overflow-hidden px-10 py-8 mt-4 border-b-8 border-slate-900/30 w-full">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-white/5 blur-[120px] rounded-full -translate-y-1/2 translate-x-1/4"></div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-6">
                <div class="p-4 bg-white/20 backdrop-blur-xl rounded-2xl shadow-2xl border-2 border-white/30 text-white">
                    <i class="fas fa-truck-loading text-3xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl md:text-3xl font-black text-white uppercase tracking-tighter leading-none">Logistik BBM Masuk</h2>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="w-2.5 h-2.5 bg-emerald-400 rounded-full animate-pulse"></span>
                        <p class="text-blue-100 text-xs font-black uppercase tracking-[0.3em] italic opacity-80">Monitoring Stok & Inbound Supply Lanal Banten</p>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('bbm-masuk.create') }}" 
               class="group bg-white text-[#000066] hover:bg-slate-900 hover:text-white px-8 py-4 rounded-xl font-black text-xs uppercase tracking-widest shadow-2xl transition-all duration-300 hover:-translate-y-1 flex items-center gap-3 border-b-4 border-indigo-200 hover:border-slate-800">
                <i class="fas fa-plus-circle text-xl group-hover:rotate-90 transition-transform duration-500"></i>
                Input BBM Baru
            </a>
        </div>
    </div>

    {{-- 2. TABEL RIWAYAT --}}
    <div class="w-full">
        @if(session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl mb-4 font-black italic uppercase text-sm">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-700 p-4 rounded-xl mb-4 font-black italic uppercase text-sm">
                ⚠️ {{ session('error') }}
            </div>
        @endif
         {{-- Pencarian --}}
        <div class="flex items-center gap-4 mb-6 px-2">
        <form id="searchForm" action="{{ route('bbm-masuk.index') }}" method="GET" class="relative w-full max-w-sm group">
            {{-- Input Field dengan efek Shadow & Ring --}}
            <input type="text" 
                name="search" 
                id="searchInput" 
                value="{{ request('search') }}" 
                placeholder="Cari SP3M, DO, atau BBM..." 
                class="w-full pl-12 pr-10 py-3 rounded-2xl border border-slate-300 bg-white/50 backdrop-blur-sm focus:bg-white focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none text-xs font-bold uppercase transition-all duration-300 shadow-sm group-hover:border-indigo-300">
            
            {{-- Icon Search --}}
            <div class="absolute left-4 top-3.5 text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                <i class="fas fa-search"></i>
            </div>

            {{-- Tombol Reset --}}
            @if(request('search'))
                <a href="{{ route('bbm-masuk.index') }}" class="absolute right-4 top-3.5 text-slate-400 hover:text-rose-500 transition-colors">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </form>

        {{-- Info status pencarian (Opsional - mempercantik UX) --}}
        @if(request('search'))
            <div class="text-[10px] font-black uppercase text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-full border border-indigo-100 animate-fade-in">
                Menampilkan hasil: "{{ request('search') }}"
            </div>
        @endif
    </div>
        <div class="flex items-center gap-4 mb-4 mx-2">
            <h3 class="text-xl font-black text-black uppercase tracking-tighter italic flex items-center">
                <i class="fas fa-history text-blue-700 mr-2"></i> Riwayat Penerimaan BBM
            </h3>
            <div class="h-[3px] flex-1 bg-slate-200 rounded-full"></div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl border-2 border-slate-200 overflow-hidden w-full">
            <div class="overflow-x-auto">
                <table class="w-full border-separate border-spacing-0 whitespace-nowrap text-left">
                    <thead>
                        <tr class="bg-gradient-to-r from-slate-900 via-[#000044] to-[#000066] text-white">
                            <th class="px-5 py-5 text-center text-xs font-black uppercase tracking-widest border-b border-white/10 w-16">No</th>
                            <th class="px-6 py-5 text-left text-xs font-black uppercase tracking-widest border-b border-white/10 w-44">Waktu Masuk</th>
                            <th class="px-8 py-5 text-center text-xs font-black uppercase tracking-widest border-b border-white/10 w-56">Jenis BBM / Pelumas</th>
                            <th class="px-6 py-5 text-right text-xs font-black uppercase tracking-widest border-b border-white/10 w-40">Volume</th>
                            <th class="px-8 py-5 text-center text-xs font-black uppercase tracking-widest border-b border-white/10" style="min-width: 400px;">Dokumen SP3M / DO</th>
                            <th class="px-6 py-5 text-left text-xs font-black uppercase tracking-widest border-b border-white/10">Catatan/Ket</th>
                            <th class="px-6 py-5 text-center text-xs font-black uppercase tracking-widest border-b border-white/10 w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-[13px] font-bold text-slate-900 bg-white">
                        @forelse ($transaksi_masuk as $transaksi)
                        <tr class="hover:bg-blue-50/50 transition-all duration-200 group">
                            <td class="px-5 py-3.5 text-center font-black text-black italic text-base border-r border-slate-100">
                                {{ ($transaksi_masuk->currentPage() - 1) * $transaksi_masuk->perPage() + $loop->iteration }}
                            </td>
                            
                            <td class="px-6 py-3.5 border-r border-slate-100">
                                <div class="flex flex-col">
                                    <span class="font-black text-black leading-none uppercase">
                                        {{ $transaksi->tanggal_masuk ? \Carbon\Carbon::parse($transaksi->tanggal_masuk)->format('d M Y') : '-' }}
                                    </span>
                                    <span class="text-[9px] font-black text-blue-600 uppercase tracking-wider mt-1">Confirmed System</span>
                                </div>
                            </td>

                            <td class="px-8 py-3.5 text-center border-r border-slate-100">
                                <span class="text-sm font-black uppercase italic text-slate-900 tracking-wider whitespace-nowrap">
                                    {{ str_replace('_', ' ', $transaksi->jenis_bbm) }}
                                </span>
                            </td>
                            
                            <td class="px-6 py-3.5 text-right border-r border-slate-100">
                                <div class="flex items-baseline justify-end gap-0.5">
                                    <span class="text-base font-black text-black tracking-tighter leading-none">
                                        {{ number_format($transaksi->jumlah_masuk, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] font-black text-slate-500 uppercase">Ltr</span>
                                </div>
                            </td>

                            <td class="px-8 py-3.5 border-r border-slate-100">
                                <div class="flex flex-row gap-3 justify-center items-center w-full text-[12px]">
                                    <span class="bg-slate-100 px-3 py-1.5 rounded-lg font-black text-slate-800 border border-slate-300 font-mono flex-1 text-center shadow-sm">
                                        SP3M: {{ $transaksi->nomor_sp3m ?? '-' }}
                                    </span>
                                    <span class="bg-blue-50 px-3 py-1.5 rounded-lg font-black text-blue-700 border border-blue-200 font-mono flex-1 text-center shadow-sm">
                                        DO: {{ $transaksi->DO ?? '-' }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-3.5 text-left border-r border-slate-100">
                                <p class="font-black text-slate-800 uppercase italic leading-tight whitespace-normal max-w-sm break-words text-xs">
                                    {{ $transaksi->keterangan ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-3.5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('bbm-masuk.edit', $transaksi->id) }}" 
                                       class="text-indigo-600 hover:text-indigo-900 transform hover:scale-125 transition-all">
                                        <i class="fas fa-edit text-base"></i>
                                    </a>
                                    
                                    <form action="{{ route('bbm-masuk.destroy', $transaksi->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus data? Stok menyesuaikan otomatis.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-900 transform hover:scale-125 transition-all">
                                            <i class="fas fa-trash-alt text-base"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center text-slate-400 font-black uppercase text-xl tracking-widest opacity-30">Data Kosong</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 3. MENU PAGINATION (SUDAH FIX MENGGUNAKAN VARIABEL $TRANSAKSI_MASUK) --}}
            <div class="p-4 flex flex-col sm:flex-row items-center justify-between bg-white border-t border-slate-100 gap-3">
                <div class="flex items-center gap-3">
                    <div class="bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-wider border border-indigo-100">
                        Menampilkan {{ $transaksi_masuk->firstItem() ?? 0 }} - {{ $transaksi_masuk->lastItem() ?? 0 }} dari {{ $transaksi_masuk->total() }} Log Transaksi
                    </div>
                </div>

                <nav class="flex items-center gap-1.5">
                    @if ($transaksi_masuk->onFirstPage())
                        <span class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-slate-50 text-slate-300 cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                    @else
                        <a href="{{ $transaksi_masuk->previousPageUrl() }}" class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-white border border-slate-200 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm active:scale-90">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    @endif

                    <div class="flex items-center gap-1">
                        @foreach ($transaksi_masuk->getUrlRange(max(1, $transaksi_masuk->currentPage() - 2), min($transaksi_masuk->lastPage(), $transaksi_masuk->currentPage() + 2)) as $page => $url)
                            @if ($page == $transaksi_masuk->currentPage())
                                <span class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-indigo-600 text-white font-black shadow-md shadow-indigo-100">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 font-bold hover:border-indigo-600 hover:text-indigo-600 transition-all">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    </div>

                    @if ($transaksi_masuk->hasMorePages())
                        <a href="{{ $transaksi_masuk->nextPageUrl() }}" class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-white border border-slate-200 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm active:scale-90">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    @else
                        <span class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-slate-50 text-slate-300 cursor-not-allowed">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    @endif
                </nav>

                <div class="hidden sm:flex items-center gap-1.5">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Halaman</p>
                    <span class="bg-slate-100 px-2.5 py-0.5 rounded-md font-black text-indigo-700 text-[11px]">{{ $transaksi_masuk->currentPage() }} / {{ $transaksi_masuk->lastPage() }}</span>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
</style>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchForm');
        let typingTimer;

        searchInput.addEventListener('input', function () {
            // Berikan efek visual loading
            searchInput.classList.add('ring-indigo-500', 'border-indigo-500');
            
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function () {
                searchForm.submit();
            }, 600); // Sedikit lebih lambat untuk kenyamanan user
        });
    });
</script>
