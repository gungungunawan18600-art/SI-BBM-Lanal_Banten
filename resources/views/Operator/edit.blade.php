@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">
    <div class="bg-gradient-to-r from-indigo-900 to-blue-800 p-8 rounded-[2rem] shadow-xl text-white flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-black uppercase tracking-tighter">Edit Data Operator</h2>
            <p class="text-blue-200 text-xs font-bold uppercase tracking-widest mt-1">Sesuaikan informasi personel</p>
        </div>
        <a href="{{ route('operator-spbu.index') }}" class="bg-white/20 hover:bg-white/30 px-6 py-3 rounded-xl font-bold text-xs uppercase transition-all">
            Batal
        </a>
    </div>

    <div class="max-w-2xl bg-white p-8 rounded-[2.5rem] shadow-2xl border border-slate-100 mx-auto">
        <form action="{{ route('operator-spbu.update', $operator->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                <input type="text" name="nama_operator" value="{{ $operator->nama_operator }}" required 
                       class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl font-bold focus:border-indigo-500 transition-all outline-none">
            </div>

            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor WhatsApp (62xxx)</label>
                <input type="text" name="nomor_wa" value="{{ $operator->nomor_wa }}" required 
                       class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl font-bold focus:border-indigo-500 transition-all outline-none">
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-5 rounded-2xl font-black shadow-lg uppercase tracking-widest transition-all active:scale-95">
                Update Data Operator
            </button>
        </form>
    </div>
</div>
@endsection