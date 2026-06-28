@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f8fafc] py-10 px-4">
    <div class="container mx-auto max-w-4xl">
        
        {{-- HEADER BANNER --}}
        <div class="bg-gradient-to-r from-slate-800 to-black rounded-t-[2.5rem] p-10 shadow-lg text-center md:text-left border-b-4 border-indigo-600">
            <h1 class="text-3xl font-black text-white tracking-tighter uppercase italic">Edit Data Alutsista</h1>
            <div class="flex items-center justify-center md:justify-start gap-2 mt-2">
                <span class="w-2 h-2 bg-indigo-500 rounded-full animate-ping"></span>
                <p class="text-slate-300 font-bold text-[10px] uppercase tracking-[0.3em]">Update Database Logistik • Lanal Banten</p>
            </div>
        </div>

        {{-- BOX FORM --}}
        <div class="bg-white border-x border-b border-slate-100 rounded-b-[2.5rem] p-10 shadow-2xl">
            
            @if ($errors->any())
                <div class="bg-rose-50 border-l-8 border-rose-500 text-rose-700 px-6 py-4 rounded-2xl mb-8 shadow-sm">
                    <p class="font-black uppercase italic text-xs">⚠️ Validasi Gagal:</p>
                    <ul class="mt-1 list-disc list-inside font-bold text-[11px]">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('alutsista.update', $alutsista->alt_id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic font-black">
                    
                    {{-- DROPDOWN KATEGORI UNIT (WAJIB) --}}
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[11px] uppercase tracking-[0.4em] text-indigo-600 ml-4">Kategori Unit & Kapasitas <span class="text-rose-600">*</span></label>
                        <div class="relative">
                            <i class="fas fa-layer-group absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <select name="unit_id" required
                                    class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 appearance-none cursor-pointer">
                                @foreach($units as $u)
                                    <option value="{{ $u->id_unit }}" {{ old('unit_id', $alutsista->unit_id) == $u->id_unit ? 'selected' : '' }}>
                                        {{ strtoupper($u->name) }} (MAX: {{ $u->max_capacity_ltr }} LTR)
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-6 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- NOMOR LAMBUNG --}}
                    <div class="space-y-2">
                        <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Nomor Lambung / Plat <span class="text-rose-600">*</span></label>
                        <div class="relative">
                            <i class="fas fa-hashtag absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="text" name="alt_nomor" required
                                   class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 uppercase" 
                                   value="{{ old('alt_nomor', $alutsista->alt_nomor) }}">
                        </div>
                    </div>

                    {{-- NAMA UNIT --}}
                    <div class="space-y-2">
                        <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Nama Alutsista <span class="text-rose-600">*</span></label>
                        <div class="relative">
                            <i class="fas fa-ship absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="text" name="alt_nama" required
                                   class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 uppercase" 
                                   value="{{ old('alt_nama', $alutsista->alt_nama) }}">
                        </div>
                    </div>

                    {{-- PERSONEL PEMEGANG --}}
                    <div class="space-y-2">
                        <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Personel Pemegang</label>
                        <div class="relative">
                            <i class="fas fa-user-shield absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="text" name="alt_pemegang" 
                                   class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 uppercase" 
                                   value="{{ old('alt_pemegang', $alutsista->alt_pemegang) }}">
                        </div>
                    </div>

                    {{-- KONTAK HP --}}
                    <div class="space-y-2">
                        <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Kontak HP</label>
                        <div class="relative">
                            <i class="fas fa-phone absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="text" name="alt_hp" 
                                   class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300" 
                                   value="{{ old('alt_hp', $alutsista->alt_hp) }}">
                        </div>
                    </div>

                    {{-- POSISI --}}
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Posisi / Lokasi Saat Ini</label>
                        <div class="relative">
                            <i class="fas fa-map-marker-alt absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="text" name="alt_posisi" 
                                   class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 uppercase" 
                                   value="{{ old('alt_posisi', $alutsista->alt_posisi) }}">
                        </div>
                    </div>

                    {{-- KETERANGAN --}}
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Keterangan Tambahan</label>
                        <div class="relative">
                            <i class="fas fa-comment-dots absolute left-6 top-8 text-slate-400"></i>
                            <textarea name="alt_keterangan" rows="3" 
                                      class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-6 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 uppercase italic leading-tight">{{ old('alt_keterangan', $alutsista->alt_keterangan) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="mt-12 pt-8 border-t-2 border-slate-50 flex flex-col md:flex-row justify-end gap-5">
                    <a href="{{ route('alutsista.index') }}" 
                       class="px-10 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 hover:text-rose-600 transition-all text-center">
                        <i class="fas fa-times mr-2"></i> Batal Revisi
                    </a>
                    <button type="submit" 
                            class="group bg-indigo-600 hover:bg-black text-white px-12 py-5 rounded-3xl font-black text-sm uppercase tracking-[0.3em] shadow-2xl shadow-indigo-100 transition-all duration-500 hover:-translate-y-2 flex items-center justify-center gap-4 border-b-8 border-indigo-800 hover:border-black">
                        <i class="fas fa-sync-alt text-xl group-hover:rotate-180 transition-transform duration-700"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<style>
    textarea { resize: none; }
    select::-ms-expand { display: none; }
</style>
@endsection