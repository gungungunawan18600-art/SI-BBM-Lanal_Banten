@extends('layouts.app')  

@section('content')

{{-- Alert Validasi --}}
@if ($errors->any())
    <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-700 p-4 rounded-2xl mb-6 italic font-black text-xs uppercase">
        <ul>
            @foreach ($errors->all() as $error)
                <li>⚠️ {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="p-6 space-y-6 animate-fade-in italic">
    {{-- Header Edit --}}
    <div class="bg-gradient-to-r from-indigo-800 to-blue-700 p-8 rounded-[2.5rem] shadow-xl text-white relative overflow-hidden">
        <div class="relative z-10 flex items-center gap-4">
            <a href="{{ route('permintaan-bbm.index') }}" class="bg-white/20 p-3 rounded-2xl hover:bg-white/30 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-black uppercase tracking-tighter italic leading-none">Edit & Konfirmasi Permintaan</h2>
                <p class="text-[10px] text-blue-100 opacity-70 uppercase tracking-[0.3em] font-black mt-2">NOMOR: {{ $permintaan->nomor_permintaan }}</p>
            </div>
        </div>
    </div>

    {{-- Form Container --}}
    <div class="bg-white rounded-[3rem] shadow-2xl p-8 border border-slate-100">
        <form action="{{ route('permintaan-bbm.update', $permintaan->id_permintaan) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- --- BAGIAN 1: DATA PERMINTAAN & KENDARAAN --- --}}
                <div class="space-y-6">
                    <h3 class="text-indigo-600 font-black text-[11px] uppercase tracking-[0.2em] border-l-4 border-indigo-600 pl-3">Data Personel & Kendaraan</h3>
                    
                    {{-- Nama Peminta --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Nama Personel / Peminta</label>
                        <input type="text" name="nama_peminta" value="{{ $permintaan->nama_peminta }}" required
                               class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl font-black text-slate-800 focus:border-indigo-600 outline-none uppercase shadow-inner">
                    </div>

                    {{-- Pilih Kendaraan --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Pilih Unit Randis (DB)</label>
                        <select name="alt_id" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl font-black text-slate-800 focus:border-indigo-600 outline-none appearance-none shadow-inner">
                            <option value="">-- UNIT LUAR DINAS / MANUAL --</option>
                            @foreach($alutsista as $alt)
                                <option value="{{ $alt->alt_id }}" {{ $permintaan->alt_id == $alt->alt_id ? 'selected' : '' }}>
                                    {{ $alt->alt_nomor }} - {{ strtoupper($alt->alt_nama) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Input Nomor Manual --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Nomor Plat / Unit (Manual)</label>
                        <input type="text" name="alt_nomor_manual" value="{{ $permintaan->alt_nomor_manual }}" placeholder="CONTOH: B 1234 XYZ"
                               class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl font-black text-slate-800 focus:border-indigo-600 outline-none uppercase shadow-inner">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        {{-- Jenis BBM --}}
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Jenis BBM</label>
                            <select name="jenis_bbm" required class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl font-black text-slate-800 outline-none">
                                @foreach($bbm as $b)
                                    <option value="{{ $b->nama_bbm }}" {{ strtoupper($permintaan->jenis_bbm) == strtoupper($b->nama_bbm) ? 'selected' : '' }}>{{ strtoupper($b->nama_bbm) }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jumlah Permintaan --}}
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Volume (L)</label>
                            <input type="number" name="jumlah_permintaan" 
                                   value="{{ $permintaan->jumlah_permintaan == floor($permintaan->jumlah_permintaan) ? (int)$permintaan->jumlah_permintaan : $permintaan->jumlah_permintaan }}" 
                                   required step="any"
                                   class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl font-black text-indigo-900 focus:border-indigo-600 outline-none shadow-inner text-xl text-center">
                        </div>
                    </div>
                </div>

                {{-- --- BAGIAN 2: STATUS & OPERATOR --- --}}
                <div class="space-y-6 bg-slate-50 p-7 rounded-[3rem] border-2 border-slate-100 shadow-sm">
                    <h3 class="text-rose-600 font-black text-[11px] uppercase tracking-[0.2em] border-l-4 border-rose-600 pl-3">Status & Petugas Jaga</h3>

                    {{-- Pilih Status --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Status Persetujuan</label>
                        <select name="status" class="w-full px-6 py-4 border-2 border-slate-200 rounded-2xl font-black text-[11px] uppercase tracking-widest focus:ring-2 focus:ring-indigo-500 shadow-sm
                            {{ $permintaan->status == 'disetujui' ? 'text-emerald-600 border-emerald-200 bg-emerald-50' : ($permintaan->status == 'pending' ? 'text-amber-500 bg-amber-50' : 'text-rose-600 bg-rose-50') }}">
                            <option value="pending" {{ $permintaan->status == 'pending' ? 'selected' : '' }}>ANTREAN (PENDING)</option>
                            <option value="disetujui" {{ $permintaan->status == 'disetujui' ? 'selected' : '' }}>DISETUJUI (ACC)</option>
                            <option value="ditolak" {{ $permintaan->status == 'ditolak' ? 'selected' : '' }}>DITOLAK (REJECT)</option>
                        </select> 
                    </div>

                    {{-- Pilih Operator Jaga (FIXED AUTO-SELECT) --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Petugas Jaga SPBU</label>
                        <select name="nomor_operator" class="w-full px-6 py-4 border-2 border-slate-200 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-sm bg-white outline-none focus:border-indigo-600">
                            <option value="">-- PILIH PETUGAS JAGA --</option>
                            @foreach($operators as $op)
                                {{-- Jika nomor WA operator sama dengan yang tersimpan, maka otomatis terpilih --}}
                               <option value="{{ $op->nomor_wa }}" {{ (string)$permintaan->operator_wa === (string)$op->nomor_wa ? 'selected' : '' }}>
                                    {{ strtoupper($op->nama_operator) }} ({{ $op->nomor_wa }})
                               </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-start gap-3 p-4 bg-indigo-50 rounded-2xl border border-indigo-100 mt-4">
                        <i class="fas fa-info-circle text-indigo-600 mt-0.5"></i>
                        <p class="text-[9px] text-indigo-800 font-bold leading-relaxed uppercase tracking-tight">
                            Perubahan status menjadi "DISETUJUI" akan memicu sistem untuk memotong saldo stok BBM dan mencatat log penggunaan secara otomatis.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Kegiatan --}}
            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Kegiatan / Keperluan Operasional</label>
                <textarea name="kegiatan" rows="3" required placeholder="CONTOH: PATROLI WILAYAH PERAIRAN"
                          class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-3xl font-black text-slate-800 focus:border-indigo-600 outline-none uppercase shadow-inner">{{ $permintaan->kegiatan }}</textarea>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col md:flex-row justify-between items-center pt-8 border-t-2 border-slate-50 gap-6">
                <div class="flex flex-col">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Waktu Update Terakhir:</span>
                    <span class="text-[11px] font-black text-slate-600 uppercase">{{ \Carbon\Carbon::parse($permintaan->updated_at)->translatedFormat('d F Y • H:i') }}</span>
                </div>
                
                <button type="submit" class="w-full md:w-auto bg-slate-950 hover:bg-indigo-900 text-white px-16 py-5 rounded-[2rem] font-black uppercase tracking-widest text-[11px] transition-all shadow-2xl flex items-center justify-center gap-4 border-b-8 border-slate-800 active:scale-95">
                    <i class="fas fa-save text-base"></i>
                    Simpan & Update Logistik
                </button>
            </div>
        </form>
    </div>
</div>
@endsection