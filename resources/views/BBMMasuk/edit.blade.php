@extends('layouts.app')

@section('content')
<div class="p-6 animate-fade-in space-y-8 pb-10">

    {{-- 1. HEADER BANNER (Kuning untuk Mode Edit) --}}
    <div class="relative bg-gradient-to-r from-amber-500 via-amber-600 to-amber-700 rounded-[3rem] shadow-xl relative overflow-hidden px-12 py-10 mx-6 mt-6 border-b-8 border-amber-800/30 text-white">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-white/5 blur-[120px] rounded-full -translate-y-1/2 translate-x-1/4"></div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="flex items-center gap-8">
                <div class="p-5 bg-white/20 backdrop-blur-xl rounded-3xl shadow-2xl border-2 border-white/30 text-white">
                    <i class="fas fa-edit text-4xl"></i>
                </div>
                <div>
                    <h2 class="text-3xl md:text-4xl font-black text-white uppercase tracking-tighter leading-none">Edit Logistik BBM Masuk</h2>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="w-3 h-3 bg-white rounded-full animate-pulse"></span>
                        <p class="text-white text-xs font-black uppercase tracking-[0.4em] italic opacity-80">Revisi Data Inbound Supply • Lanal Banten</p>
                    </div>
                </div>
            </div>
            
            {{-- PERBAIKAN 1: Ganti route kembali --}}
            <a href="{{ route('bbm-masuk.index') }}" 
               class="group bg-white hover:bg-slate-900 text-amber-800 hover:text-white px-10 py-5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-2xl transition-all duration-500 hover:-translate-y-2 flex items-center gap-4 border-b-4 border-amber-200 hover:border-slate-800">
                <i class="fas fa-arrow-left text-2xl group-hover:-translate-x-2 transition-transform duration-500"></i>
                Kembali
            </a>
        </div>
    </div>

    {{-- 2. FORM EDIT --}}
    <div class="px-6">
        {{-- Tampilkan Error jika ada --}}
        @if(session('error'))
            <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-700 p-4 rounded-2xl mb-6 font-black italic uppercase text-xs">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-[3.5rem] shadow-2xl border-2 border-slate-200 p-12 mx-auto max-w-7xl">
            {{-- PERBAIKAN 2: Ganti route action ke bbm-masuk.update --}}
            <form action="{{ route('bbm-masuk.update', $transaksi->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8 italic font-black">
                @csrf
                @method('PUT')

                {{-- Waktu Masuk --}}
                <div class="space-y-3">
                    <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Waktu Masuk <span class="text-rose-600">*</span></label>
                    <div class="relative">
                        <i class="fas fa-calendar-alt absolute left-6 top-1/2 -translate-y-1/2 text-amber-600 text-xl"></i>
                        <input type="date" name="tanggal_masuk" value="{{ $transaksi->tanggal_masuk }}" required
                               class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-amber-500/20 focus:border-amber-600 transition-all duration-300">
                    </div>
                </div>

                {{-- Jenis BBM --}}
                <div class="space-y-3">
                    <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Jenis BMP <span class="text-rose-600">*</span></label>
                    <div class="relative">
                        <i class="fas fa-gas-pump absolute left-6 top-1/2 -translate-y-1/2 text-amber-600 text-xl"></i>
                        <select name="jenis_bbm" required
                                class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-amber-500/20 focus:border-amber-600 transition-all duration-300 uppercase appearance-none">
                            <option value="" disabled>Pilih Jenis</option>
                            @foreach($bbm as $b)
                                <option value="{{ $b->nama_bbm }}" {{ $transaksi->jenis_bbm == $b->nama_bbm ? 'selected' : '' }}>
                                    {{ $b->nama_bbm }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute right-6 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                    </div>
                </div>

                {{-- Volume --}}
                <div class="space-y-3">
                    <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Volume (Liter) <span class="text-rose-600">*</span></label>
                    <div class="relative">
                        <i class="fas fa-filter absolute left-6 top-1/2 -translate-y-1/2 text-amber-600 text-xl"></i>
                        <input type="number" name="jumlah_masuk" value="{{ $transaksi->jumlah_masuk }}" required step="0.01"
                               class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-amber-500/20 focus:border-amber-600 transition-all duration-300 tabular-nums">
                        <span class="absolute right-6 top-1/2 -translate-y-1/2 text-slate-400 text-sm">Ltr</span>
                    </div>
                </div>

                {{-- Nomor SP3M --}}
                <div class="space-y-3">
                    <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Nomor SP3M</label>
                    <div class="relative">
                        <i class="fas fa-file-contract absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 text-xl"></i>
                        <input type="text" name="nomor_sp3m" value="{{ $transaksi->nomor_sp3m }}" required
                               class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-amber-500/20 focus:border-amber-600 transition-all duration-300 uppercase font-mono tracking-widest">
                    </div>
                </div>

                {{-- Nomor DO --}}
                <div class="space-y-3">
                    <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Nomor DO (Delivery Order)</label>
                    <div class="relative">
                        <i class="fas fa-receipt absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 text-xl"></i>
                        <input type="text" name="DO" value="{{ $transaksi->DO }}" required
                               class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-amber-500/20 focus:border-amber-600 transition-all duration-300 uppercase font-mono tracking-widest">
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="space-y-3 md:col-span-2">
                    <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Catatan/Keterangan</label>
                    <div class="relative">
                        <i class="fas fa-comment-alt absolute left-6 top-8 text-slate-400 text-xl"></i>
                        <textarea name="keterangan" rows="4"
                                  class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-6 font-black text-black text-[15px] focus:ring-4 focus:ring-amber-500/20 focus:border-amber-600 transition-all duration-300 uppercase italic leading-tight">{{ $transaksi->keterangan }}</textarea>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <div class="md:col-span-2 pt-8 flex justify-end gap-5">
                    <button type="submit" 
                            class="group bg-amber-600 hover:bg-slate-900 text-white px-12 py-5 rounded-2xl font-black text-sm uppercase tracking-widest shadow-2xl transition-all duration-500 hover:-translate-y-2 flex items-center gap-4 border-b-4 border-amber-800 hover:border-slate-800">
                        <i class="fas fa-check-circle text-2xl group-hover:rotate-[360deg] transition-transform duration-700"></i>
                        Simpan Perubahan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection