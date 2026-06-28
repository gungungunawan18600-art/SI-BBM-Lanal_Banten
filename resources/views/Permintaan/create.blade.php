@extends('layouts.app')

@section('content')
<style>
    * { box-sizing: border-box; }
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f1f5f9;
        color: #0f172a;
        -webkit-font-smoothing: antialiased;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .fade-in { animation: fadeIn 0.25s ease forwards; }

    /* ---- LAYOUT FULL SCREEN MOBILE (1 FRAME LAYAR PENH) ---- */
    .page-admin { width: 100%; margin: 0; padding: 0.75rem; display: flex; flex-direction: column; gap: 1rem; }

    /* ---- HEADER - LOGO BESAR DI TENGAH, TULISAN DI BAWAH ---- */
    .header-card-admin {
        background: linear-gradient(135deg, #000022 0%, #000044 50%, #000066 100%);
        border-bottom: 5px solid #b45309; 
        border-radius: 24px;
        padding: 1.5rem 1.25rem;
        display: flex;
        flex-direction: column; 
        align-items: center;    
        justify-content: center;
        gap: 12px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
        position: relative;
        overflow: hidden;
        width: 100%;
        text-align: center;     
    }
    .header-card-admin::before {
        content: ''; position: absolute; top: 0; right: 0; width: 150px; height: 150px;
        background: rgba(255,255,255,0.04); blur: 40px; transform: translate(30px, -30px);
    }
    
    /* Kotak luar diperkecil & dibuat pas agar ruang biru atas-bawah tidak boros */
    .logo-box-admin {
        width: 48px; height: 48px;
        border-radius: 14px;
        background: #fff;
        border: 2px solid #fbbf24; 
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    /* Gambar logo fisik di dalamnya dinaikkan maksimal agar terlihat besar dan jelas */
    .logo-box-admin img { 
        width: 44px; height: 44px; 
        object-fit: contain; 
    }

    .header-text-admin h1 { font-size: 24px; font-weight: 800; color: #fff; line-height: 1; tracking-tighter: -0.05em; text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
    .header-text-admin p  { font-size: 10px; font-weight: 800; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.08em; margin-top: 5px; }
    .header-badge-admin {
        display: inline-block; margin-top: 6px;
        font-size: 9px; font-weight: 800; letter-spacing: 0.06em;
        background: #fbbf24; color: #000022; 
        padding: 3px 12px; border-radius: 8px; text-transform: uppercase;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }

    /* ---- ALERT ---- */
    .alert-admin {
        border-radius: 14px; padding: 12px 14px;
        font-size: 13px; font-weight: 800;
        display: flex; align-items: center; gap: 8px;
        text-transform: uppercase;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .alert-success-admin { background: #10b981; color: #fff; border-bottom: 4px solid #047857; }
    .alert-error-admin   { background: #ef4444; color: #fff; border-bottom: 4px solid #b91c1c; }

    /* ---- FORM CARD ---- */
    .form-card-admin {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 16px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        width: 100%;
    }
    .form-card-title-admin {
        font-size: 13px; font-weight: 800; color: #000044;
        text-transform: uppercase; letter-spacing: 0.08em;
        padding-bottom: 10px;
        border-bottom: 3px solid #000044;
        display: flex; align-items: center; gap: 6px;
    }

    /* ---- FIELDS VIBRANT ---- */
    .field-admin { display: flex; flex-direction: column; gap: 6px; width: 100%; }
    .field-admin label { font-size: 11px; color: #000044; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; margin-left: 2px; }
    .field-admin input,
    .field-admin select {
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #f8fafc;
        border: 2px solid #cbd5e1;
        border-radius: 14px;
        padding: 12px 14px;
        width: 100%;
        outline: none;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        -webkit-appearance: none;
        appearance: none;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
    }
    .field-admin select { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23000044' stroke-width='3'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; }
    .field-admin input:focus, .field-admin select:focus { border-color: #000066; background: #fff; box-shadow: 0 0 0 4px rgba(0, 0, 68, 0.15); transform: translateY(-1px); }
    .field-admin input[readonly] { color: #1e3a8a; background: #eff6ff; border-color: #bfdbfe; cursor: default; font-style: italic; }
    .field-admin input[readonly]:focus { box-shadow: none; border-color: #bfdbfe; transform: none; }

    /* ---- GRID 2 ---- */
    .grid2-admin { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    /* ---- MODE UPLOAD KAMERA ASLI ---- */
    .file-area-admin {
        border: 2.5px dashed #000044;
        border-radius: 14px;
        padding: 22px 14px;
        text-align: center;
        background: #f0f4f8;
        cursor: pointer;
        display: flex; flex-direction: column; align-items: center; gap: 6px;
        transition: all 0.2s ease;
    }
    .file-area-admin:hover { border-color: #fbbf24; background: rgba(251, 191, 36, 0.05); }
    .file-area-admin i    { font-size: 26px; color: #000044; }
    .file-area-admin span { font-size: 13px; font-weight: 800; color: #000044; }
    .file-area-admin small{ font-size: 11px; color: #64748b; font-weight: 600; }
    .file-area-admin input[type="file"] {
        position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
    }
    .file-wrapper-admin { position: relative; }

    .preview-bar-admin {
        display: none;
        margin-top: 8px;
        background: #dcfce7;
        border: 2px solid #22c55e;
        border-radius: 14px;
        padding: 8px 14px;
        align-items: center;
        justify-content: space-between;
    }
    .preview-bar-admin.show { display: flex; }
    .preview-bar-admin span { font-size: 12px; font-weight: 800; color: #15803d; }
    .preview-bar-admin img  { max-height: 42px; max-width: 75px; object-fit: contain; border-radius: 8px; border: 2px solid #22c55e; }

    /* ---- ACTIONS ---- */
    .submit-btn-admin {
        background: linear-gradient(135deg, #0f172a 0%, #000033 100%);
        color: #fff;
        border: none;
        border-radius: 16px;
        padding: 15px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 6px;
        transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border-b-4 border-slate-950;
        box-shadow: 0 6px 20px rgba(0, 0, 51, 0.2);
    }
    .submit-btn-admin:hover   { background: #000044; transform: translateY(-1px); }
    .submit-btn-admin:active  { transform: translateY(3px); border-b-0; box-shadow: none; }

    .cancel-btn-admin {
        background: #f1f5f9;
        color: #475569;
        border: 2px solid #cbd5e1;
        border-radius: 16px;
        padding: 15px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        text-align: center;
        transition: all 0.2s ease;
        border-b-4 border-slate-300;
    }
    .cancel-btn-admin:hover { background: #e2e8f0; }
    .cancel-btn-admin:active { transform: translateY(3px); border-b-0; }

    /* ---- DEKORASI LUAR DINAS (ROSE/RED THEME) ---- */
    .manual-container-admin { display: none; }
    .manual-container-admin.show { display: block; }
    .field-manual-admin input { background: #fff5f5; border-color: #fca5a5; color: #991b1b; }
    .field-manual-admin label { color: #dc2626; }
    .field-manual-admin input:focus { border-color: #dc2626; box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.15); }
</style>

<div class="page-admin">

    <div class="header-card-admin fade-in">
        <div class="logo-box-admin">
            <img src="{{ asset('images/logo_lanal.png') }}" alt="Logo Lanal Banten">
        </div>
        <div class="header-text-admin">
            <h1>SI-BBM</h1>
            <p>Pangkalan TNI AL Banten</p>
            <span class="header-badge-admin"><i class="fas fa-shield-alt mr-1"></i> Logistik Intel System</span>
        </div>
    </div>

    <div class="form-card-admin fade-in">
        <div class="form-card-title-admin">
            <i class="fas fa-edit text-blue-900 mr-1"></i> Input Permintaan Manual
        </div>

        {{-- Menampilkan Pesan Error Validasi Laravel --}}
        @if ($errors->any())
            <div class="alert-admin alert-error-admin fade-in">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li><i class="fas fa-exclamation-triangle mr-2"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('permintaan-bbm.store') }}" method="POST" enctype="multipart/form-data" 
              id="formBbmManual" onsubmit="return kustomValidasiForm(event)" class="space-y-4">
            @csrf
            
            {{-- 1. NAMA PEMOHON --}}
            <div class="field-admin form-group-validate">
                <label for="nama_peminta">Nama Personel / Pemohon</label>
                <input type="text" name="nama_peminta" id="nama_peminta" required value="{{ old('nama_peminta') }}"
                       placeholder="Contoh: Kopka Sarodi"
                       oninvalid="this.setCustomValidity('Nama pemohon wajib diisi!')" oninput="this.setCustomValidity('')">
            </div>

            {{-- 2. PILIH KENDARAAN & JENIS UNIT --}}
            <div class="grid2-admin">
                <div class="field-admin form-group-validate">
                    <label for="kendaraan_select">Nomor Randis</label>
                    <select name="alt_id" id="kendaraan_select" required 
                            oninvalid="this.setCustomValidity('Silakan pilih nomor randis atau unit luar dinas!')" oninput="this.setCustomValidity('')">
                        <option value="" disabled selected>Pilih Nomor</option>
                        @foreach($alutsista as $alt)
                            <option value="{{ $alt->alt_id }}" data-nama="{{ $alt->alt_nama ?? '-' }}">
                                {{ $alt->alt_nomor }}
                            </option>
                        @endforeach
                        <option value="manual">— Unit luar dinas</option>
                    </select>
                </div>

                <div class="field-admin form-group-validate">
                    <label for="jenis_unit_display">Jenis Unit</label>
                    <input type="text" id="jenis_unit_display" readonly placeholder="Otomatis terisi...">
                </div>
            </div>

            {{-- 3. INPUT MANUAL (Luar Dinas) --}}
            <div id="manual_input_fields" class="manual-container-admin form-group-validate">
                <div class="grid2-admin bg-rose-50/40 p-4 rounded-2xl border border-rose-200">
                    <div class="field-admin field-manual-admin">
                        <label for="alt_nomor_manual">No. Plat Manual</label>
                        <input type="text" name="alt_nomor_manual" id="alt_nomor_manual" placeholder="Contoh: B 1234 ABC">
                    </div>
                    <div class="field-admin field-manual-admin">
                        <label for="alt_jenis_manual">Jenis Kendaraan</label>
                        <input type="text" name="alt_jenis_manual" id="alt_jenis_manual" placeholder="Contoh: Avanza">
                    </div>
                </div>
            </div>

            {{-- BBM & VOLUME --}}
            <div class="grid2-admin">
                <div class="field-admin form-group-validate">
                    <label for="jenis_bbm">BBM / Oli</label>
                    <select name="jenis_bbm" id="jenis_bbm" required>
                        <option value="" disabled selected>Pilih Jenis</option>
                        @foreach($bbm as $b)
                            <option value="{{ $b->nama_bbm }}">{{ strtoupper($b->nama_bbm) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field-admin form-group-validate">
                    <label for="jumlah_permintaan">Jumlah (Liter)</label>
                    <input type="number" name="jumlah_permintaan" id="jumlah_permintaan" step="0.01" required min="1"
                           oninvalid="this.setCustomValidity('Jumlah volume bbm wajib diisi minimal 1 liter!')" oninput="this.setCustomValidity('')"
                           style="text-align:center" placeholder="0">
                </div>
            </div>

            {{-- 4. KEGIATAN --}}
            <div class="field-admin form-group-validate">
                <label for="kegiatan">Tujuan / Kegiatan</label>
                <input type="text" name="kegiatan" id="kegiatan" required 
                       placeholder="Contoh: Patroli Perbatasan Sektor Selatan"
                       oninvalid="this.setCustomValidity('Tujuan atau nama kegiatan kedinasan wajib diisi!')" oninput="this.setCustomValidity('')">
            </div>

            {{-- MODE UPLOAD KAMERA FISIK SERAGAM --}}
            <div class="field-admin form-group-validate">
                <label>Dokumentasi / Foto Bukti Fisik</label>
                <div class="file-wrapper-admin">
                    <div class="file-area-admin" id="fileArea">
                        <i class="fas fa-camera"></i>
                        <span>Ambil atau pilih foto bukti</span>
                        <small>JPEG / PNG · Maks. 5 MB</small>
                        <input type="file" name="foto_bukti" id="foto_bukti"
                               accept="image/jpeg,image/png" capture="environment" required
                               onchange="previewImage(this)"
                               oninvalid="this.setCustomValidity('Ambil bukti foto fisik pengisian terlebih dahulu!')" oninput="this.setCustomValidity('')">
                    </div>
                    <div class="preview-bar-admin" id="preview_container">
                        <span><i class="fas fa-check-circle"></i> Bukti Kamera Berhasil Disimpan</span>
                        <img id="image_live_preview" src="#" alt="Preview">
                    </div>
                </div>
            </div>

            {{-- BANNER NOTIFIKASI ERROR HP --}}
            <div id="notif_error_hp" class="alert-admin alert-error-admin" style="display:none">
                <i class="fas fa-exclamation-triangle"></i> GAGAL! Periksa kembali kolom input yang kosong!
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="grid2-admin pt-2">
                <a href="{{ route('permintaan-bbm.index') }}" class="cancel-btn-admin flex items-center justify-center">
                    Batal
                </a>
                <button type="submit" class="submit-btn-admin flex items-center justify-center gap-1.5">
                    <i class="fas fa-paper-plane text-xs"></i> Kirim Permintaan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// LOGIKA SINKRONISASI SELEKSI KENDARAAN RANDIS
document.getElementById('kendaraan_select').addEventListener('change', function() {
    const manualFields = document.getElementById('manual_input_fields');
    const displayJenis = document.getElementById('jenis_unit_display');
    const selectedOption = this.options[this.selectedIndex];
    
    const inputManualPlat = document.getElementById('alt_nomor_manual');
    const inputManualJenis = document.getElementById('alt_jenis_manual');
    
    if (this.value === 'manual') {
        manualFields.classList.add('show');
        displayJenis.value = 'INPUT MANUAL';
        displayJenis.style.color = '#b91c1c';
        displayJenis.style.background = '#fff5f5';
        displayJenis.style.borderColor = '#fca5a5';
        
        // Buat input manual menjadi required
        inputManualPlat.required = true;
        inputManualJenis.required = true;
    } else {
        manualFields.classList.remove('show');
        const namaUnit = selectedOption.getAttribute('data-nama');
        displayJenis.value = namaUnit || 'DATA TIDAK DITEMUKAN';
        displayJenis.style.color = '';
        displayJenis.style.background = '';
        displayJenis.style.borderColor = '';
        
        // Matikan required input manual
        inputManualPlat.required = false;
        inputManualJenis.required = false;
        inputManualPlat.value = '';
        inputManualJenis.value = '';
    }
});

// STREAM LIVE CAMERA PREVIEW 
function previewImage(input) {
    const bar     = document.getElementById('preview_container');
    const preview = document.getElementById('image_live_preview');
    const bannerError = document.getElementById('notif_error_hp');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            bar.classList.add('show');
            document.getElementById('fileArea').style.borderColor = '#22c55e';
            document.getElementById('fileArea').style.background  = '#f0fdf4';
            bannerError.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// CUSTOM VALIDATION SCROLL HP MURNI
function kustomValidasiForm(event) {
    const form  = document.getElementById('formBbmManual');
    const notif = document.getElementById('notif_error_hp');
    if (!form.checkValidity()) {
        event.preventDefault();
        notif.style.display = 'flex';
        const invalid = form.querySelector(':invalid');
        if (invalid) {
            const grup = invalid.closest('.form-group-validate') || invalid;
            grup.scrollIntoView({ behavior: 'smooth', block: 'center' });
            invalid.style.borderColor = '#ef4444';
            setTimeout(() => invalid.focus(), 400);
        }
        return false;
    }
    notif.style.display = 'none';
    return true;
}

/* ---- REFRESH TIMEOUT SUKSES ---- */
@if(session('success'))
    setTimeout(() => window.location.reload(true), 800);
@endif
</script>
@endsection