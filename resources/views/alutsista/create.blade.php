@extends('layouts.app')

@section('content')
<div class="container p-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-black uppercase tracking-tighter italic">Tambah Data Alutsista Baru</h2>
        <a class="group bg-slate-800 hover:bg-black text-white px-6 py-2 rounded-xl font-black text-xs uppercase tracking-widest transition-all flex items-center gap-2" href="{{ route('alutsista.index') }}">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-rose-50 border-l-8 border-rose-500 text-rose-700 px-6 py-4 rounded-2xl mb-6 shadow-lg" role="alert">
            <strong class="font-black uppercase italic">⚠️ Ada masalah dengan input Anda:</strong>
            <ul class="mt-2 list-disc list-inside font-bold text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('alutsista.store') }}" method="POST" class="bg-white p-10 rounded-[2.5rem] shadow-2xl border-2 border-slate-100">
        @csrf 
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 italic font-black">
            
            {{-- 1. DROPDOWN KATEGORI UNIT (WAJIB ADA) --}}
            <div class="md:col-span-2 space-y-2">
                <label for="unit_id" class="text-[11px] uppercase tracking-[0.4em] text-indigo-600 ml-4">Kategori Unit & Kapasitas Tangki <span class="text-rose-600">*</span></label>
                <div class="relative">
                    <i class="fas fa-shuttle-van absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <select name="unit_id" id="unit_id" required
                            class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 appearance-none cursor-pointer">
                        <option value="" disabled selected>PILIH KATEGORI ALUTSISTA</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id_unit }}" {{ old('unit_id') == $unit->id_unit ? 'selected' : '' }}>
                                {{ strtoupper($unit->name) }} (MAX: {{ $unit->max_capacity_ltr }} LITER)
                            </option>
                        @endforeach
                    </select>
                    <i class="fas fa-chevron-down absolute right-6 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                </div>
            </div>

            {{-- Nomor Alutsista --}}
            <div class="space-y-2">
                <label for="alt_nomor" class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Nomor Lambung / Plat <span class="text-rose-600">*</span></label>
                <div class="relative">
                    <i class="fas fa-hashtag absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="alt_nomor" id="alt_nomor" required
                           class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 uppercase" 
                           placeholder="CONTOH: VIII-01-23" value="{{ old('alt_nomor') }}">
                </div>
            </div>

            {{-- Nama Alutsista --}}
            <div class="space-y-2">
                <label for="alt_nama" class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Nama Alutsista <span class="text-rose-600">*</span></label>
                <div class="relative">
                    <i class="fas fa-ship absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="alt_nama" id="alt_nama" required
                           class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 uppercase" 
                           placeholder="NAMA KAPAL / KENDARAAN" value="{{ old('alt_nama') }}">
                </div>
            </div>
            
            {{-- Nama Pemegang --}}
            <div class="space-y-2">
                <label for="alt_pemegang" class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Nama Pemegang / Driver <span class="text-rose-600">*</span></label>
                <div class="relative">
                    <i class="fas fa-user-shield absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="alt_pemegang" id="alt_pemegang" required
                           class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 uppercase" 
                           placeholder="NAMA PERSONEL" value="{{ old('alt_pemegang') }}">
                </div>
            </div>

            {{-- Nomor HP --}}
            <div class="space-y-2">
                <label for="alt_hp" class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Nomor HP</label>
                <div class="relative">
                    <i class="fas fa-phone absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="alt_hp" id="alt_hp" 
                           class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300" 
                           placeholder="0812xxxx" value="{{ old('alt_hp') }}">
                </div>
            </div>
            
            {{-- Posisi --}}
            <div class="md:col-span-2 space-y-2">
                <label for="alt_posisi" class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Posisi / Satuan Lokasi</label>
                <div class="relative">
                    <i class="fas fa-map-marker-alt absolute left-6 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="alt_posisi" id="alt_posisi" 
                           class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-5 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 uppercase" 
                           placeholder="LOKASI PENEMPATAN" value="{{ old('alt_posisi') }}">
                </div>
            </div>

            {{-- Keterangan --}}
            <div class="md:col-span-2 space-y-2">
                <label for="alt_keterangan" class="text-[11px] uppercase tracking-[0.4em] text-slate-500 ml-4">Keterangan Tambahan</label>
                <div class="relative">
                    <i class="fas fa-comment-dots absolute left-6 top-8 text-slate-400"></i>
                    <textarea name="alt_keterangan" id="alt_keterangan" rows="3" 
                              class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-16 py-6 font-black text-black text-[15px] focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all duration-300 uppercase italic leading-tight" 
                              placeholder="CATATAN TAMBAHAN...">{{ old('alt_keterangan') }}</textarea>
                </div>
            </div>
        </div>

        <div class="mt-10 flex justify-end">
            <button type="submit" class="group bg-indigo-600 hover:bg-slate-900 text-white px-12 py-5 rounded-3xl font-black text-sm uppercase tracking-[0.3em] shadow-2xl shadow-indigo-200 transition-all duration-500 hover:-translate-y-2 flex items-center gap-4 border-b-8 border-indigo-800 hover:border-slate-800">
                <i class="fas fa-save text-2xl group-hover:scale-125 transition-transform duration-500"></i>
                Simpan Alutsista
            </button>
        </div>
    </form>
</div>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .container { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    textarea { resize: none; }
</style>
@endsection