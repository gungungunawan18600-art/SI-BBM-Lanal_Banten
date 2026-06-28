@forelse($permintaan as $index => $p)  
    {{-- Efek Zebra Striped Selang-seling --}}
    <tr class="hover:bg-indigo-50/60 transition-all border-b border-slate-200 group text-[14px] even:bg-slate-50/80 bg-white">
        
        {{-- 1. NO --}}
        <td class="px-3 py-5 text-center font-black text-black border-r border-slate-50">
            {{ ($permintaan->currentPage() - 1) * $permintaan->perPage() + $loop->iteration }}
        </td>
        
        {{-- 2. WAKTU & PEMOHON --}}
        <td class="px-4 py-5 text-left leading-tight">
            <div class="flex flex-col">
                <span class="text-[10px] text-indigo-700 font-black uppercase tracking-widest mb-1">
                    {{ \Carbon\Carbon::parse($p->tanggal_permintaan)->format('d/m/y • H:i') }}
                </span>
                <span class="font-black text-black uppercase flex items-center gap-2 text-[15px]">
                    <i class="fas fa-user-circle text-indigo-600"></i>
                    {{ $p->nama_peminta ?? 'PERSONEL' }}
                </span>
            </div>
        </td>

        {{-- 3. NO REQ --}}
        <td class="px-3 py-5 text-center font-mono font-black tracking-tighter text-black bg-slate-100/30">
            {{ $p->nomor_permintaan }}
        </td>

        {{-- 4. NOMOR RANDIS --}}
        <td class="px-4 py-5 text-center">
            <div class="font-black text-black tracking-tighter uppercase text-[17px]">
                @if($p->alt_id) 
                    <span class="text-blue-800">{{ $p->alt_nomor }}</span>
                @else 
                    <span class="text-rose-700">{{ $p->alt_nomor_manual ?? 'NON-DINAS' }}</span> 
                @endif
            </div>
        </td>

        {{-- 5. JENIS UNIT --}}
        <td class="px-4 py-5 text-center">
            <span class="text-[11px] font-black text-black uppercase tracking-widest px-3 py-1 bg-white rounded-lg border border-slate-200 shadow-sm">
                {{ $p->alt_nama ?? $p->alt_jenis_manual ?? 'BANTUAN' }}
            </span>
        </td>

       {{-- 6. BBM & PELUMAS (WARNA DINAMIS) --}}
        <td class="px-3 py-5 text-center">
            @php
                $jenisBbmLower = strtolower($p->jenis_bbm);
                
                if (str_contains($jenisBbmLower, 'pertalite')) {
                    $warnaClass = 'border-emerald-500 text-emerald-700 bg-emerald-50'; // HIJAU
                } elseif (str_contains($jenisBbmLower, 'solar') || str_contains($jenisBbmLower, 'biosolar')) {
                    $warnaClass = 'border-orange-500 text-orange-700 bg-orange-50'; // ORANGE
                } elseif (str_contains($jenisBbmLower, 'pelumas') || str_contains($jenisBbmLower, 'oli')) {
                    $warnaClass = 'border-blue-950 text-blue-950 bg-blue-50'; // BIRU TUA NAVY PEKAT
                } else {
                    $warnaClass = 'border-indigo-500 text-indigo-700 bg-indigo-50'; // DEFAULT LAINNYA
                }
            @endphp

            <div class="inline-block px-4 py-1.5 rounded-lg text-[11px] font-black uppercase border-2 {{ $warnaClass }}">
                {{ $p->jenis_bbm }}
            </div>
        </td>

        {{-- 7. VOLUME --}}
        <td class="px-4 py-5 text-center">
            <div class="flex flex-col items-center">
                <span class="text-2xl font-black text-black tracking-tighter leading-none">{{ number_format($p->jumlah_permintaan) }}</span>
                <span class="text-[9px] text-black font-black uppercase tracking-widest mt-1 opacity-50">LITER</span>
            </div>
        </td>

        {{-- 8. KEGIATAN --}}
        <td class="px-4 py-5 text-left">
            <span class="font-black text-black uppercase italic text-[12px] leading-tight block max-w-[150px] truncate" title="{{ $p->kegiatan }}">
                {{ $p->kegiatan }}
            </span>
        </td>

        {{-- 8. EDOMETER --}}
        <td class="px-4 py-4 text-center bg-slate-50/60 border-x border-slate-100">
            @if($p->foto_bukti)
                <button type="button" onclick="bukaModalFotoKm('{{ asset('uploads/foto_bukti/' . $p->foto_bukti) }}', '{{ $p->alt_id ? $p->alt_nomor : ($p->alt_nomor_manual ?? 'UNIT') }}')"
                        class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider text-cyan-700 hover:text-white bg-cyan-50 hover:bg-cyan-600 border-2 border-cyan-300/80 py-1.5 px-3 rounded-xl transition-all duration-200 shadow-sm cursor-pointer transform hover:scale-105 active:scale-95">
                    <i class="fas fa-tachometer-alt"></i> CEK ODOMETER
                </button>
            @else
                <span class="inline-block px-2.5 py-1 text-[9px] font-black text-slate-400 bg-slate-100 border border-slate-200 rounded-lg italic select-none">
                    TANPA FOTO
                </span>
            @endif
        </td>

        {{-- 9. JAGA SPBU (FIXED: MUNCUL NAMA & NO HP) --}}
        <td class="px-3 py-5 text-center">
            @if(strtolower($p->status) == 'pending')
                <select name="nomor_operator" form="form-status-{{ $p->id_permintaan }}" required 
                    class="text-[11px] font-black p-2.5 border-2 border-black rounded-xl bg-white w-32 text-black focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer shadow-sm">
                    <option value="">PILIH JAGA</option>
                    @foreach($operators as $op)
                        <option value="{{ $op->nomor_wa }}">{{ strtoupper($op->nama_operator) }}</option>
                    @endforeach
                </select>
            @else
                @php
                    $waClean = preg_replace('/[^0-9]/', '', $p->operator_wa);
                    $petugas = $operators->first(function($item) use ($waClean) {
                        return preg_replace('/[^0-9]/', '', $item->nomor_wa) == $waClean;
                    });
                @endphp
                <div class="flex flex-col items-center gap-1 bg-indigo-50 p-2 rounded-xl border border-indigo-100 shadow-sm min-w-[120px]">
                    <div class="flex items-center gap-1.5">
                        <i class="fas fa-user-shield text-indigo-700 text-[10px]"></i>
                        <span class="text-[11px] font-black uppercase italic text-indigo-900 leading-none">
                            {{ $petugas->nama_operator ?? 'PETUGAS' }}
                        </span>
                    </div>
                    <span class="text-[9px] font-bold text-indigo-600 tracking-tighter">
                        {{ $p->operator_wa ?? '-' }}
                    </span>
                </div>
            @endif
        </td>

        {{-- 10. STATUS & KONFIRMASI --}}
        <td class="px-4 py-5 text-center">
            @if(strtolower($p->status) == 'pending')
                <div class="flex gap-1 justify-center">
                    {{-- FORM SETUJU --}}
                    <form action="{{ route('permintaan-bbm.update-status', $p->id_permintaan) }}" method="POST" id="form-status-{{ $p->id_permintaan }}">
                        @csrf
                        <input type="hidden" name="status" value="disetujui">
                        <input type="hidden" name="jumlah_disetujui" value="{{ $p->jumlah_permintaan }}">
                        <button type="submit" class="bg-emerald-600 text-white text-[10px] font-black py-2.5 px-3 rounded-lg shadow-lg hover:bg-emerald-700 transition-all uppercase tracking-tighter">SETUJU</button>
                    </form>

                    {{-- FORM TOLAK (PAKAI JAVASCRIPT UNTUK ALASAN) --}}
                    <form action="{{ route('permintaan-bbm.update-status', $p->id_permintaan) }}" method="POST" onsubmit="return confirmTolak(this)">
                        @csrf
                        <input type="hidden" name="status" value="ditolak">
                        <input type="hidden" name="alasan" class="alasan-hidden">
                        <button type="submit" class="bg-rose-600 text-white text-[10px] font-black py-2.5 px-3 rounded-lg shadow-lg hover:bg-rose-700 transition-all uppercase tracking-tighter">TOLAK</button>
                    </form>
                </div>
            @else
                <div class="flex flex-col items-center">
                    <span class="{{ strtolower($p->status) == 'disetujui' ? 'text-emerald-700 bg-emerald-100 border-emerald-200' : 'text-rose-700 bg-rose-100 border-rose-200' }} px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest border shadow-sm">
                        {{ $p->status }}
                    </span>
                    @if(strtolower($p->status) == 'ditolak' && $p->alasan_penolakan)
                        <span class="text-[8px] font-black text-rose-600 uppercase mt-1 italic max-w-[100px] truncate" title="{{ $p->alasan_penolakan }}">
                            Ket: {{ $p->alasan_penolakan }}
                        </span>
                    @endif
                </div>
            @endif
        </td>
        
        {{-- 11. AKSI --}}
        <td class="px-4 py-5 text-center border-l border-slate-50">
            <div class="flex items-center justify-center gap-4">
                <a href="{{ route('permintaan-bbm.edit', $p->id_permintaan) }}" class="text-indigo-600 hover:text-indigo-900 transform hover:scale-125 transition-all">
                    <i class="fas fa-edit text-lg"></i>
                </a>
                <form action="{{ route('permintaan-bbm.destroy', $p->id_permintaan) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-rose-600 hover:text-rose-900 transform hover:scale-125 transition-all">
                        <i class="fas fa-trash-alt text-lg"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="11" class="px-6 py-24 text-center text-black font-black uppercase text-xl italic opacity-20">Antrean Kosong</td>
    </tr>
@endforelse

<script>
// Fungsi untuk memunculkan kotak input alasan penolakan
function confirmTolak(form) {
    let alasan = prompt("MASUKKAN ALASAN PENOLAKAN:");
    if (alasan === null) return false; 
    if (alasan.trim() === "") {
        alert("Alasan wajib diisi!");
        return false;
    }
    form.querySelector('.alasan-hidden').value = alasan;
    return true;
}
</script>
