@extends('layouts.app')

@section('content')
<div class="p-2 space-y-4 animate-fade-in text-sm">
    
    {{-- 1. NOTIFIKASI (Lebih Tipis) --}}
    @if(session('success'))
    <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-3 rounded-xl mb-2 flex items-center gap-2 animate-fade-in shadow-md shadow-emerald-100/50">
        <i class="fas fa-check-circle text-base"></i>
        <p class="text-[11px] font-black uppercase italic tracking-wider">{{ session('success') }}</p>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-700 p-3 rounded-xl mb-2 flex items-center gap-2 animate-bounce shadow-md shadow-rose-100/50">
        <i class="fas fa-exclamation-triangle text-base"></i>
        <p class="text-[11px] font-black uppercase italic tracking-wider">{{ session('error') }}</p>
    </div>
    @endif

    {{-- 2. BANNER HEADER (Dikecilkan Padding & Ukurannya) --}}
    <div class="bg-gradient-to-r from-indigo-700 via-blue-600 to-indigo-800 p-5 rounded-[1.8rem] shadow-lg relative overflow-hidden border-b-4 border-indigo-900/30">
        <div class="absolute top-0 right-0 w-24 h-24 bg-white/5 -rotate-45 translate-x-8 -translate-y-8"></div>
        
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 relative z-10">
            {{-- Sisi Kiri: Judul --}}
            <div class="flex items-center gap-4">
                <div class="bg-white/10 p-3 rounded-2xl backdrop-blur-xl border border-white/20 text-white">
                    <i class="fas fa-gas-pump text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-xl md:text-2xl font-black text-white tracking-tighter uppercase leading-none">Logistik BBM</h2>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                        <p class="text-blue-100 text-[9px] font-black uppercase tracking-[0.2em] opacity-80">Pangkalan TNI AL Banten</p>
                    </div>
                </div>
            </div>

            {{-- Sisi Kanan: Statistik & Tombol (Ramping) --}}
            <div class="flex items-center gap-4">
                <div class="text-center border-x border-white/10 px-4">
                    <p class="text-[8px] font-black uppercase tracking-widest text-blue-200 opacity-70">Total Antrean</p>
                    <p id="total-count" class="text-xl font-black text-white tracking-tighter">
                        {{ $permintaan->total() }} <span class="text-[10px] opacity-50 uppercase">Data</span>
                    </p>
                </div>
                
                <a href="{{ route('permintaan-bbm.create') }}" class="group bg-white text-indigo-700 hover:bg-indigo-900 hover:text-white px-5 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-wider transition-all flex items-center gap-2 shadow-md">
                    <i class="fas fa-plus-circle group-hover:rotate-90 transition-transform"></i> 
                    Emergency Input
                </a>
            </div>
        </div>
    </div>

    {{-- 3. SEARCH & KARTU STOK (Lebih Padat) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        {{-- Sisi Kiri: Search --}}
        <div class="lg:col-span-4 bg-white rounded-2xl p-2.5 shadow-sm border border-slate-100 flex items-center">
            <div class="relative w-full">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                <input type="text" id="searchInput" placeholder="Cari Personel / Randis..." 
                       class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border-none rounded-xl text-[11px] font-bold focus:ring-2 focus:ring-indigo-500 transition-all text-slate-700 shadow-inner">
            </div>
        </div>

        {{-- Sisi Kanan: Kartu Stok --}}
        <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-5 gap-2">
            @php
                $stokData = DB::table('tbl_stok_bbm')->get();
                $getStok = function($nama) use ($stokData) {
                    $item = $stokData->where('jenis_bbm', $nama)->first();
                    return number_format($item->stock_akhir ?? 0);
                };
            @endphp

            {{-- Pertalite --}}
            <div class="bg-emerald-600 rounded-2xl p-2.5 text-white shadow border-b-2 border-emerald-800 transition-transform hover:-translate-y-0.5">
                <p class="text-[8px] font-black uppercase tracking-widest opacity-70 mb-0.5"><i class="fas fa-gas-pump mr-1"></i> Pertalite</p>
                <p class="text-base font-black tracking-tighter">{{ $getStok('PERTALITE') }} <span class="text-[8px]">L</span></p>
            </div>

            {{-- Bio Solar --}}
            <div class="bg-orange-500 rounded-2xl p-2.5 text-white shadow border-b-2 border-orange-700 transition-transform hover:-translate-y-0.5">
                <p class="text-[8px] font-black uppercase tracking-widest opacity-70 mb-0.5"><i class="fas fa-truck mr-1"></i> Bio Solar</p>
                <p class="text-base font-black tracking-tighter">{{ $getStok('BIO SOLAR') }} <span class="text-[8px]">L</span></p>
            </div>

            {{-- Prima XP --}}
            <div class="bg-slate-800 rounded-2xl p-2.5 text-white shadow border-b-2 border-slate-950 transition-transform hover:-translate-y-0.5">
                <p class="text-[8px] font-black uppercase tracking-widest text-amber-400 mb-0.5"><i class="fas fa-oil-can mr-1"></i> PrimaXP</p>
                <p class="text-base font-black tracking-tighter">{{ $getStok('PRIMA XP') }} <span class="text-[8px]">L</span></p>
            </div>

            {{-- Meditran S40 --}}
            <div class="bg-slate-800 rounded-2xl p-2.5 text-white shadow border-b-2 border-slate-950 transition-transform hover:-translate-y-0.5">
                <p class="text-[8px] font-black uppercase tracking-widest text-amber-400 mb-0.5"><i class="fas fa-oil-can mr-1"></i> Meditran</p>
                <p class="text-base font-black tracking-tighter">{{ $getStok('MEDITRAN S40') }} <span class="text-[8px]">L</span></p>
            </div>

            {{-- Mesrania 2T --}}
            <div class="bg-slate-800 rounded-2xl p-2.5 text-white shadow border-b-2 border-slate-950 transition-transform hover:-translate-y-0.5">
                <p class="text-[8px] font-black uppercase tracking-widest text-amber-400 mb-0.5"><i class="fas fa-oil-can mr-1"></i> Mesrania</p>
                <p class="text-base font-black tracking-tighter">{{ $getStok('MESRANIA 2T') }} <span class="text-[8px]">L</span></p>
            </div>
        </div>
    </div>

    {{-- 4. CONTAINER TABEL UTAMA (Padding Cell Dipangkas dari py-6 ke py-3) --}}
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto scrollbar-hide">
            <table class="w-full text-left border-separate border-spacing-0">
                <thead>
                    <tr class="bg-gradient-to-r from-indigo-700 via-blue-600 to-indigo-800 text-white">
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-center border-b border-white/10">No</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-left border-b border-white/10">Waktu & Pemohon</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-center border-b border-white/10">No Request</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-center border-b border-white/10">No. Randis</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-center border-b border-white/10">Jenis Unit</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-center border-b border-white/10">BBM</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-center border-b border-white/10">Volume</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-left border-b border-white/10">Kegiatan</th>
                        <th class="px-3 py-3 text-center bg-indigo-950/50 border-x border-indigo-800 text-[11px] font-black uppercase">Validasi Edometer</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-center border-b border-white/10">Jaga SPBU</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-center border-b border-white/10">Status</th>
                        <th class="px-3 py-3.5 text-[11px] font-black uppercase text-center border-b border-white/10">Aksi</th>
                    </tr>
                </thead>
                <tbody id="log-permintaan" class="divide-y divide-slate-200">
                    @include('Permintaan._list')
                </tbody>
            </table>
        </div>
    </div>

    {{-- 5. NAVIGATION PAGE (PAGINATION - Ramping) --}}
    <div class="mt-4 flex flex-col sm:flex-row items-center justify-between bg-white p-4 rounded-2xl shadow-md border border-slate-100 gap-3">
        <div class="flex items-center gap-3">
            <div class="bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-wider border border-indigo-100">
                Menampilkan {{ $permintaan->firstItem() ?? 0 }} - {{ $permintaan->lastItem() ?? 0 }} dari {{ $permintaan->total() }} Antrean
            </div>
        </div>

        <nav class="flex items-center gap-1.5">
            @if ($permintaan->onFirstPage())
                <span class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-slate-50 text-slate-300 cursor-not-allowed">
                    <i class="fas fa-chevron-left"></i>
                </span>
            @else
                <a href="{{ $permintaan->previousPageUrl() }}" class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-white border border-slate-200 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm active:scale-90">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif

            <div class="flex items-center gap-1">
                @foreach ($permintaan->getUrlRange(max(1, $permintaan->currentPage() - 2), min($permintaan->lastPage(), $permintaan->currentPage() + 2)) as $page => $url)
                    @if ($page == $permintaan->currentPage())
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

            @if ($permintaan->hasMorePages())
                <a href="{{ $permintaan->nextPageUrl() }}" class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-white border border-slate-200 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm active:scale-90">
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
            <span class="bg-slate-100 px-2.5 py-0.5 rounded-md font-black text-indigo-700 text-[11px]">{{ $permintaan->currentPage() }} / {{ $permintaan->lastPage() }}</span>
        </div>
    </div>
</div>

{{-- MODAL POP-UP PREVIEW FOTO ODOMETER --}}
<div id="modalFotoKm" class="fixed inset-0 z-50 hidden bg-slate-950/80 backdrop-blur-md items-center justify-center p-4 transition-all duration-300">
    <div class="bg-white border-4 border-slate-900 rounded-[2rem] max-w-sm w-full overflow-hidden shadow-2xl transform scale-95 transition-transform duration-300" id="boxModalCard">
        <div class="px-5 py-3 bg-slate-900 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-yellow-400 animate-pulse"></span>
                <h3 class="text-[10px] font-black text-white uppercase tracking-widest">BUKTI KILOMETER - <span id="textPlatNomor"></span></h3>
            </div>
            <button type="button" onclick="tutupModalFotoKm()" class="text-slate-400 hover:text-white text-xl font-black transition-colors">&times;</button>
        </div>
        <div class="p-4 bg-slate-100 flex justify-center items-center min-h-[200px]">
            <img id="tagImgTargetKm" src="" class="max-h-[280px] w-full object-contain rounded-xl border-2 border-white shadow-lg" alt="Bukti Odometer Kendaraan">
        </div>
        <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 text-center">
            <button type="button" onclick="tutupModalFotoKm()" class="bg-slate-950 hover:bg-slate-800 text-white text-[9px] font-black py-2 px-5 rounded-lg uppercase tracking-wider transition duration-150 shadow-md">
                TUTUP
            </button>
        </div>
    </div>
</div>

{{-- SCRIPT MANAGEMENT --}}
<script>
    let isInteracting = false;
    const searchInput = document.getElementById('searchInput');

    searchInput.addEventListener('focus', () => { isInteracting = true; });
    searchInput.addEventListener('blur', () => { isInteracting = false; });
    searchInput.addEventListener('input', () => {
        isInteracting = searchInput.value.trim().length > 0;
    });

    function refreshTable() {
        const urlParams = new URLSearchParams(window.location.search);
        const currentPage = urlParams.get('page') || 1;

        if (isInteracting || searchInput.value.trim().length > 0 || currentPage > 1) {
            return; 
        }

        fetch("{{ route('permintaan-bbm.index') }}", { 
            headers: { "X-Requested-With": "XMLHttpRequest" } 
        })
        .then(res => res.text())
        .then(html => { 
            const tableBody = document.getElementById('log-permintaan');
            if (tableBody) {
                tableBody.innerHTML = html;
            }
        })
        .catch(err => console.warn("Refresh delay..."));
    }

    setInterval(refreshTable, 5000);

    searchInput.addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('#log-permintaan tr');

        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
        });
    });

    function bukaModalFotoKm(urlGambar, platNomor) {
        const modal = document.getElementById('modalFotoKm');
        const card = document.getElementById('boxModalCard');
        document.getElementById('tagImgTargetKm').src = urlGambar;
        document.getElementById('textPlatNomor').innerText = platNomor;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            card.classList.remove('scale-95');
            card.classList.add('scale-100');
        }, 10);
    }

    function tutupModalFotoKm() {
        const modal = document.getElementById('modalFotoKm');
        const card = document.getElementById('boxModalCard');
        card.classList.remove('scale-100');
        card.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }, 150);
    }

    function confirmTolak(form) {
        let alasan = prompt("MASUKKAN ALASAN PENOLAKAN:");
        if (alasan === null) return false; 
        if (alasan.trim() === "") {
            alert("Alasan penolakan wajib diisi!");
            return false;
        }
        form.querySelector('.alasan-hidden').value = alasan;
        return true;
    }
</script>
@endsection