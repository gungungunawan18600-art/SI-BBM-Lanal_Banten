@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-indigo-900 to-blue-800 p-8 rounded-[2rem] shadow-xl text-white">
        <h2 class="text-2xl font-black uppercase tracking-tighter">Manajemen Operator SPBU</h2>
        <p class="text-blue-200 text-xs font-bold uppercase tracking-widest mt-1">Daftar Personel Piket Pengisian BBM</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Form Tambah Operator --}}
        <div class="bg-white p-6 rounded-[2rem] shadow-lg border border-slate-100">
            <h3 class="font-black text-slate-800 uppercase text-sm mb-4">Tambah Operator Baru</h3>
            <form action="{{ route('operator-spbu.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                    <input type="text" name="nama_operator" required placeholder="Masukkan Nama" 
                           class="w-full p-3 bg-slate-50 border-2 border-slate-100 rounded-xl font-bold focus:border-indigo-500 outline-none transition-all text-slate-700">
                </div>
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor WhatsApp (Gunakan 62)</label>
                    <input type="text" name="nomor_wa" placeholder="Contoh: 6287771562206" required 
                           class="w-full p-3 bg-slate-50 border-2 border-slate-100 rounded-xl font-bold focus:border-indigo-500 outline-none transition-all text-slate-700">
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-black uppercase text-xs shadow-lg hover:bg-indigo-700 transition-all active:scale-95">
                    <i class="fas fa-save mr-2"></i> Simpan Operator
                </button>
            </form>
        </div>

        {{-- Tabel Daftar Operator --}}
        <div class="md:col-span-2 bg-white rounded-[2rem] shadow-lg border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400">Nama Personel</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400">Nomor WhatsApp</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase text-slate-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($operators as $op)
                    <tr class="hover:bg-slate-50 transition-all group">
                        <td class="px-6 py-4 font-black text-slate-700 uppercase text-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-black text-[10px]">
                                    {{ strtoupper(substr($op->nama_operator, 0, 2)) }}
                                </div>
                                {{ $op->nama_operator }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <a href="https://wa.me/{{ $op->nomor_wa }}" target="_blank" class="font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-2">
                                <i class="fab fa-whatsapp"></i> {{ $op->nomor_wa }}
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center items-center gap-4">
                     
                            {{-- Tombol Edit --}}
                               <a href="{{ route('operator-spbu.edit', $op->id_operator) }}" class="text-indigo-400 hover:text-indigo-600 ...">
                                    <i class="fas fa-edit text-lg"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('operator-spbu.destroy', $op->id_operator) }}" method="POST" ...>
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-600 ...">
                                    <i class="fas fa-trash-alt text-lg"></i>
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @if($operators->isEmpty())
                <div class="p-12 text-center">
                    <i class="fas fa-users-slash text-4xl text-slate-200 mb-3"></i>
                    <p class="text-slate-400 font-black uppercase text-[10px] tracking-widest">Belum ada data operator</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection