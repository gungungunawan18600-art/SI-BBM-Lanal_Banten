@extends('layouts.app')

@section('content')
<!-- KUNCI SATU LAYAR UTAMA (Anti-Scroll Bodi Monitor) -->
<div class="animate-fade-in flex flex-col h-[calc(100vh-6rem)] overflow-hidden gap-4 pb-4">

    {{-- 1. HEADER BANNER - NAVY STYLE (Ceper & Proporsional) --}}
    <div class="relative bg-gradient-to-r from-slate-900 via-[#000033] to-[#000066] rounded-[2rem] shadow-xl overflow-hidden px-8 py-5 mx-6 mt-2 border-b-4 border-indigo-950/40 text-white shrink-0">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-white/5 blur-[100px] rounded-full -translate-y-1/2 translate-x-1/4"></div>
        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-5">
                <div class="p-3.5 bg-white/10 backdrop-blur-xl rounded-2xl shadow-xl border border-white/20 text-white">
                    <i class="fas fa-plus-circle text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl md:text-3xl font-black text-white uppercase tracking-tighter leading-none">Input BBM & Pelumas Masuk</h2>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="w-2.5 h-2.5 bg-white rounded-full animate-pulse"></span>
                        <p class="text-blue-200 text-[11px] font-black uppercase tracking-[0.2em] italic opacity-90">Logistik Supply Inbound • Lanal Banten</p>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('bbm-masuk.index') }}" 
               class="group bg-white hover:bg-slate-950 text-[#000066] hover:text-white px-6 py-3.5 rounded-xl font-black text-xs uppercase tracking-wider shadow-md transition-all duration-300 hover:-translate-y-1 flex items-center gap-2.5 border-b-4 border-slate-200 hover:border-slate-900 shrink-0">
                <i class="fas fa-arrow-left text-base group-hover:-translate-x-1 transition-transform duration-500"></i>
                Kembali
            </a>
        </div>
    </div>

    {{-- 2. FORM INPUT CONTAINER --}}
    <div class="px-6 flex-1 flex flex-col overflow-hidden gap-3">
        
        {{-- Alert Validasi Error --}}
        @if ($errors->any())
            <div class="bg-rose-50 border-l-8 border-rose-500 rounded-2xl p-4 shrink-0 shadow-md">
                <div class="flex items-center mb-1">
                    <i class="fas fa-exclamation-triangle text-rose-500 mr-2 text-base"></i>
                    <p class="font-black text-rose-700 uppercase italic text-xs">Terjadi Kesalahan Input:</p>
                </div>
                <ul class="list-disc list-inside text-rose-600 font-bold text-xs ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM CARD (Mengunci Tinggi Layar PC & Scroll Internal Aktif) -->
        <div class="bg-white rounded-[2rem] shadow-xl border-2 border-slate-200 p-8 flex flex-col flex-1 overflow-hidden">
            
            <form action="{{ route('bbm-masuk.store') }}" method="POST" class="flex flex-col justify-between h-full flex-1 italic font-black space-y-4 overflow-y-auto pr-2">
                @csrf

                <!-- GRIDS ELEMENT INPUT (Ukuran Normal Nyaman Dilihat) -->
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Jenis BBM / Pelumas --}}
                        <div class="space-y-2">
                            <label class="text-xs uppercase tracking-wider text-slate-500 ml-2 block">Jenis Komoditas <span class="text-rose-600">*</span></label>
                            <div class="relative">
                                <i class="fas fa-gas-pump absolute left-5 top-1/2 -translate-y-1/2 text-[#000066] text-lg"></i>
                                <select name="jenis_bbm" id="jenis_bbm" required
                                        class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-12 py-3.5 font-black text-slate-900 text-sm focus:ring-4 focus:ring-blue-600/10 focus:border-[#000066] transition-all duration-300 uppercase appearance-none cursor-pointer">
                                    <option value="" disabled {{ old('jenis_bbm') ? '' : 'selected' }}>Pilih Komoditas</option>
                                    @foreach($bbm as $item)
                                        <option value="{{ $item->nama_bbm }}" {{ old('jenis_bbm') == $item->nama_bbm ? 'selected' : '' }}>
                                            {{ strtoupper($item->nama_bbm) }}
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                            </div>
                        </div>

                        {{-- Jumlah Masuk --}}
                        <div class="space-y-2">
                            <label class="text-xs uppercase tracking-wider text-slate-500 ml-2 block">Volume (Liter) <span class="text-rose-600">*</span></label>
                            <div class="relative">
                                <i class="fas fa-filter absolute left-5 top-1/2 -translate-y-1/2 text-[#000066] text-lg"></i>
                                <input type="number" step="0.01" name="jumlah_masuk" value="{{ old('jumlah_masuk') }}" required
                                       class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-12 py-3.5 font-black text-slate-900 text-sm focus:ring-4 focus:ring-blue-600/10 focus:border-[#000066] transition-all duration-300 tabular-nums"
                                       placeholder="0.00">
                                <span class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 text-xs font-bold">LTR</span>
                            </div>
                        </div>

                        {{-- Tanggal Masuk --}}
                        <div class="space-y-2">
                            <label class="text-xs uppercase tracking-wider text-slate-500 ml-2 block">Tanggal Masuk <span class="text-rose-600">*</span></label>
                            <div class="relative">
                                <i class="fas fa-calendar-alt absolute left-5 top-1/2 -translate-y-1/2 text-[#000066] text-lg"></i>
                                <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required
                                       class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-12 py-3.5 font-black text-slate-900 text-sm focus:ring-4 focus:ring-blue-600/10 focus:border-[#000066] transition-all duration-300">
                            </div>
                        </div>

                        {{-- Nomor SP3M --}}
                        <div class="space-y-2">
                            <label class="text-xs uppercase tracking-wider text-slate-500 ml-2 block">Nomor SP3M <span class="text-rose-600">*</span></label>
                            <div class="relative">
                                <i class="fas fa-file-contract absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                                <input type="text" name="nomor_sp3m" value="{{ old('nomor_sp3m') }}" required
                                       class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-12 py-3.5 font-black text-slate-900 text-sm focus:ring-4 focus:ring-blue-600/10 focus:border-[#000066] transition-all duration-300 uppercase font-mono tracking-wider"
                                       placeholder="Contoh: 123/SP3M/2026">
                            </div>
                        </div>

                        {{-- Nomor DO --}}
                        <div class="grid-cols-1 md:col-span-2 space-y-2">
                            <label class="text-xs uppercase tracking-wider text-slate-500 ml-2 block">Nomor DO (Delivery Order) <span class="text-rose-600">*</span></label>
                            <div class="relative">
                                <i class="fas fa-receipt absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                                <input type="text" name="DO" value="{{ old('DO') }}" required
                                       class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-12 py-3.5 font-black text-slate-900 text-sm focus:ring-4 focus:ring-blue-600/10 focus:border-[#000066] transition-all duration-300 uppercase font-mono tracking-wider"
                                       placeholder="Contoh: DO-5454545">
                            </div>
                        </div>
                    </div>

                    {{-- Keterangan --}}
                    <div class="space-y-2">
                        <label class="text-xs uppercase tracking-wider text-slate-500 ml-2 block">Keterangan (Opsional)</label>
                        <div class="relative">
                            <i class="fas fa-comment-alt absolute left-5 top-4 text-slate-400 text-lg"></i>
                            <textarea name="keterangan" rows="2"
                                      class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-12 py-3 font-black text-slate-900 text-sm focus:ring-4 focus:ring-blue-600/10 focus:border-[#000066] transition-all duration-300 uppercase italic leading-tight"
                                      placeholder="Tambahkan catatan jika diperlukan...">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL SUBMIT STRATEGIS (Kunci Akhir 1 Frame) --}}
                <div class="pt-2 shrink-0">
                    <button type="submit" 
                            class="group w-full bg-slate-950 hover:bg-[#000044] text-white py-4 rounded-xl font-black text-sm uppercase tracking-[0.2em] shadow-lg transition-all duration-300 border-b-4 border-slate-800 hover:border-indigo-950 flex items-center justify-center gap-3">
                        <i class="fas fa-save text-lg group-hover:scale-110 transition-transform duration-300"></i>
                        Simpan Transaksi Inbound
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection