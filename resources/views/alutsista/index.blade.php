@extends('layouts.app')

@section('content')
<div class="p-2 space-y-4 animate-fade-in text-sm pb-6">

    {{-- 1. HEADER BANNER (Ramping & Serasi) --}}
    <div class="bg-gradient-to-r from-indigo-700 via-blue-600 to-indigo-800 p-5 rounded-[1.8rem] shadow-lg relative overflow-hidden border-b-4 border-indigo-900/30 mx-2 mt-2">
        <div class="absolute top-0 right-0 w-24 h-24 bg-white/5 -rotate-45 translate-x-8 -translate-y-8"></div>
        
        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/10 backdrop-blur-xl rounded-2xl border border-white/20 text-white">
                    <i class="fas fa-ship text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-xl md:text-2xl font-black text-white uppercase tracking-tighter leading-none">Katalog Alutsista</h2>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                        <p class="text-blue-100 text-[9px] font-black uppercase tracking-[0.2em] opacity-80">Pangkalan TNI AL Banten • Monitoring Terpusat</p>
                    </div>
                </div>
            </div>
            <a href="{{ route('alutsista.create') }}" class="group bg-white text-indigo-700 hover:bg-indigo-900 hover:text-white px-5 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-wider transition-all flex items-center gap-2 shadow-md">
                <i class="fas fa-plus-circle group-hover:rotate-90 transition-transform"></i>
                Tambah Unit Baru
            </a>
        </div>
    </div>

    {{-- 2. SEARCH & STATS (Lebih Padat) --}}
    <div class="px-2">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center bg-white p-2.5 rounded-2xl border border-slate-200 shadow-md">
            <div class="md:col-span-8 lg:col-span-9">
                <form action="{{ url('/alutsista') }}" method="GET" class="relative group">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-10 pr-32 py-2.5 bg-slate-50 border-none rounded-xl text-[11px] font-bold focus:ring-2 focus:ring-indigo-500 transition-all text-slate-700 shadow-inner" placeholder="Cari Nama Unit, Plat Nomor, atau Nama Pemegang...">
                    <div class="absolute inset-y-1 right-1 flex gap-1">
                        @if(request('search'))
                            <a href="{{ url('/alutsista') }}" class="px-3 bg-rose-50 text-rose-600 rounded-lg flex items-center hover:bg-rose-600 hover:text-white text-xs transition-all"><i class="fas fa-sync-alt"></i></a>
                        @endif
                        <button type="submit" class="px-4 bg-black text-white font-black text-[10px] uppercase tracking-wider rounded-lg hover:bg-blue-800 transition-all">Cari</button>
                    </div>
                </form>
            </div>
            <div class="md:col-span-4 lg:col-span-3 px-4 border-l-2 border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Total Inventaris</p>
                    <p class="text-xl font-black text-black tracking-tighter leading-none">{{ $alutsistas->total() }} <span class="text-[10px] text-blue-600 uppercase italic">Unit</span></p>
                </div>
                <div class="p-2 bg-blue-50 rounded-xl text-blue-700 text-sm"><i class="fas fa-database"></i></div>
            </div>
        </div>
    </div>

    {{-- 3. TABLE CONTAINER (Padding Vertikal Dipangkas) --}}
    <div class="px-2">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto scrollbar-hide">
                <table class="w-full border-separate border-spacing-0 text-left">
                    <thead>
                        <tr class="bg-gradient-to-r from-indigo-700 via-blue-600 to-indigo-800 text-white">
                            <th class="px-3 py-3.5 text-center text-[11px] font-black uppercase tracking-wider border-b border-white/10">No</th>
                            <th class="px-4 py-3.5 text-left text-[11px] font-black uppercase tracking-wider border-b border-white/10">Identitas Unit</th>
                            <th class="px-4 py-3.5 text-left text-[11px] font-black uppercase tracking-wider border-b border-white/10">Katalog / Nama</th>
                            <th class="px-4 py-3.5 text-left text-[11px] font-black uppercase tracking-wider border-b border-white/10">Pemegang / Driver</th>
                            <th class="px-4 py-3.5 text-left text-[11px] font-black uppercase tracking-wider border-b border-white/10">Kontak</th>
                            <th class="px-4 py-3.5 text-center text-[11px] font-black uppercase tracking-wider border-b border-white/10">Posisi</th>
                            <th class="px-4 py-3.5 text-center text-[11px] font-black uppercase tracking-wider border-b border-white/10">Keterangan</th>
                            <th class="px-4 py-3.5 text-center text-[11px] font-black uppercase tracking-wider border-b border-white/10">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-[13px]">
                        @forelse ($alutsistas as $index => $data)
                        <tr class="bg-white hover:bg-indigo-50/40 transition-all duration-200 group">
                            {{-- NOMOR --}}
                            <td class="px-3 py-3 text-center font-black text-black border-r border-slate-50">
                                {{ ($alutsistas->currentPage() - 1) * $alutsistas->perPage() + $loop->iteration }}
                            </td>
                            {{-- IDENTITAS --}}
                            <td class="px-4 py-3 whitespace-nowrap border-r border-slate-50 font-black text-blue-800 uppercase tracking-tighter text-[14px]"> 
                                {{ $data->alt_nomor }} 
                            </td>
                            {{-- NAMA --}}
                            <td class="px-4 py-3 font-black text-black uppercase tracking-tight border-r border-slate-50">
                                {{ $data->alt_nama }}
                            </td>
                            {{-- PEMEGANG --}}
                            <td class="px-4 py-3 font-bold text-slate-700 uppercase italic border-r border-slate-50">
                                <i class="fas fa-user-shield mr-1.5 text-indigo-600 text-xs"></i>{{ $data->alt_pemegang }}
                            </td>
                            {{-- KONTAK --}}
                            <td class="px-4 py-3 font-black border-r border-slate-50">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $data->alt_hp) }}" target="_blank" class="flex items-center gap-1.5 text-slate-800 hover:text-emerald-600 transition-all">
                                    <i class="fab fa-whatsapp text-emerald-500 text-base"></i>
                                    {{ $data->alt_hp }}
                                </a>
                            </td>
                            {{-- POSISI --}}
                            <td class="px-4 py-3 text-center border-r border-slate-50">
                                <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-black uppercase bg-slate-50 text-slate-800 border border-slate-200 shadow-sm">
                                    <i class="fas fa-map-marker-alt mr-1 text-indigo-600"></i> {{ $data->alt_posisi }}
                                </span>
                            </td>
                            {{-- KETERANGAN --}}
                            <td class="px-4 py-3 text-center border-r border-slate-50">
                                <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-black uppercase bg-slate-50 text-slate-800 border border-slate-200 shadow-sm">
                                    {{ $data->alt_keterangan ?? '-' }}
                                </span>
                            </td>
                            {{-- AKSI --}}
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-4">
                                    <a href="{{ route('alutsista.edit', $data->alt_id) }}" class="text-indigo-600 hover:text-indigo-900 transform hover:scale-125 transition-all" title="Edit">
                                        <i class="fas fa-edit text-base"></i>
                                    </a>
                                    <form action="{{ route('alutsista.destroy', $data->alt_id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus permanen unit ini?')" class="text-rose-600 hover:text-rose-900 transform hover:scale-125 transition-all">
                                            <i class="fas fa-trash-alt text-base"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-20 text-center text-black font-black uppercase text-xl italic opacity-20">Data Kosong</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 5. NAVIGATION PAGE (PAGINATION - DISAMAKAN SAMA PERMINTAAN BBM) --}}
            <div class="p-4 flex flex-col sm:flex-row items-center justify-between bg-white border-t border-slate-100 gap-3">
                <div class="flex items-center gap-3">
                    <div class="bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-wider border border-indigo-100">
                        Menampilkan {{ $alutsistas->firstItem() ?? 0 }} - {{ $alutsistas->lastItem() ?? 0 }} dari {{ $alutsistas->total() }} Inventaris
                    </div>
                </div>

                <nav class="flex items-center gap-1.5">
                    @if ($alutsistas->onFirstPage())
                        <span class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-slate-50 text-slate-300 cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                    @else
                        <a href="{{ $alutsistas->previousPageUrl() }}" class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-white border border-slate-200 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm active:scale-90">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    @endif

                    <div class="flex items-center gap-1">
                        @foreach ($alutsistas->getUrlRange(max(1, $alutsistas->currentPage() - 2), min($alutsistas->lastPage(), $alutsistas->currentPage() + 2)) as $page => $url)
                            @if ($page == $alutsistas->currentPage())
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

                    @if ($alutsistas->hasMorePages())
                        <a href="{{ $alutsistas->nextPageUrl() }}" class="w-8 h-8 text-xs flex items-center justify-center rounded-lg bg-white border border-slate-200 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm active:scale-90">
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
                    <span class="bg-slate-100 px-2.5 py-0.5 rounded-md font-black text-indigo-700 text-[11px]">{{ $alutsistas->currentPage() }} / {{ $alutsistas->lastPage() }}</span>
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