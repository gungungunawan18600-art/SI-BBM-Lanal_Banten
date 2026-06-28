<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>SI-BBM | LANAL BANTEN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">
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

        /* ---- LAYOUT FULL SCREEN MOBILE ---- */
        .page { width: 100%; margin: 0; padding: 0.75rem; display: flex; flex-direction: column; gap: 1rem; }

        /* ---- HEADER - RAMPING & TIPIS ---- */
        .header-card {
            background: linear-gradient(135deg, #000022 0%, #000044 50%, #000066 100%);
            border-bottom: 5px solid #b45309; 
            border-radius: 20px;
            padding: 0.75rem 1rem; 
            display: flex;
            flex-direction: row;   
            align-items: center;    
            justify-content: center;
            gap: 14px;
            box-shadow: 0 8px 12px -3px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
            width: 100%;
        }
        .header-card::before {
            content: ''; position: absolute; top: 0; right: 0; width: 120px; height: 120px;
            background: rgba(255,255,255,0.03); blur: 30px; transform: translate(20px, -20px);
        }
        .logo-box {
            width: 52px; height: 52px; 
            border-radius: 12px;
            background: #fff;
            border: 2px solid #fbbf24; 
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .logo-box img { width: 46px; height: 46px; object-fit: contain; } 
        
        .header-text { text-align: left; }
        .header-text h1 { font-size: 24px; font-weight: 900; color: #fff; line-height: 1; tracking-tighter: -0.05em; text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
        .header-text p  { font-size: 11px; font-weight: 800; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 2px; }
        .header-badge {
            display: inline-block; margin-top: 4px;
            font-size: 9px; font-weight: 900; letter-spacing: 0.04em;
            background: #fbbf24; color: #000022; 
            padding: 2px 10px; border-radius: 6px; text-transform: uppercase;
        }

        /* ---- ALERT JELAS ---- */
        .alert {
            border-radius: 16px; padding: 16px;
            font-size: 15px; font-weight: 900;
            display: flex; align-items: center; gap: 10px;
            text-transform: uppercase;
        }
        .alert-success { background: #10b981; color: #fff; border-bottom: 5px solid #047857; }
        .alert-error   { background: #ef4444; color: #fff; border-bottom: 5px solid #b91c1c; }

        /* ---- FORM CARD UTAMA - 1 FRAME MENYATU ---- */
        .form-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 16px; /* Jarak antar inputan pas di layar HP */
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            width: 100%;
        }
        .form-card-title {
            font-size: 16px; font-weight: 900; color: #000044;
            text-transform: uppercase; letter-spacing: 0.08em;
            padding-bottom: 12px;
            border-bottom: 3.5px solid #000044;
            display: flex; align-items: center; gap: 8px;
        }

        /* ---- FIELDS - RAMAH SENIOR (BESAR & TEBAL) ---- */
        .field { display: flex; flex-direction: column; gap: 6px; width: 100%; }
        .field label { font-size: 14px; color: #000044; font-weight: 900; text-transform: uppercase; letter-spacing: 0.04em; margin-left: 2px; }
        
        .field input,
        .field select {
            font-family: inherit;
            font-size: 17px; 
            font-weight: 800;
            color: #0f172a;
            background: #f8fafc;
            border: 2.5px solid #cbd5e1;
            border-radius: 16px;
            padding: 14px 16px; 
            width: 100%;
            outline: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            -webkit-appearance: none;
            appearance: none;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
        }
        .field select { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23000044' stroke-width='3.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 16px center; padding-right: 42px; }
        .field input:focus, .field select:focus { border-color: #000066; background: #fff; box-shadow: 0 0 0 5px rgba(0, 0, 68, 0.18); transform: translateY(-1px); }
        .field input[readonly] { color: #1e3a8a; background: #eff6ff; border-color: #bfdbfe; cursor: default; font-weight: 900; }
        .field input[readonly]:focus { box-shadow: none; border-color: #bfdbfe; transform: none; }

        /* ---- GRID 2 ---- */
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        /* ---- FILE UPLOAD MODE KAMERA ---- */
        .file-area {
            border: 3px dashed #000044;
            border-radius: 16px;
            padding: 24px 14px;
            text-align: center;
            background: #f0f4f8;
            cursor: pointer;
            display: flex; flex-direction: column; align-items: center; gap: 6px;
            transition: all 0.2s ease;
        }
        .file-area:hover { border-color: #fbbf24; background: rgba(251, 191, 36, 0.05); }
        .file-area i    { font-size: 32px; color: #000044; }
        .file-area span { font-size: 15px; font-weight: 900; color: #000044; }
        .file-area small{ font-size: 12px; color: #64748b; font-weight: 700; }
        .file-area input[type="file"] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
        }
        .file-wrapper { position: relative; }

        .preview-bar {
            display: none;
            margin-top: 10px;
            background: #dcfce7;
            border: 2.5px solid #22c55e;
            border-radius: 16px;
            padding: 10px 16px;
            align-items: center;
            justify-content: space-between;
        }
        .preview-bar.show { display: flex; }
        .preview-bar span { font-size: 13px; font-weight: 900; color: #15803d; }
        .preview-bar img  { max-height: 50px; max-width: 90px; object-fit: contain; border-radius: 8px; border: 2px solid #22c55e; }

        /* ---- SUBMIT BUTTON EMBUK ---- */
        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #0f172a 0%, #000033 100%);
            color: #fff;
            border: none;
            border-radius: 18px;
            padding: 18px; 
            font-family: inherit;
            font-size: 16px; 
            font-weight: 900;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-top: 10px;
            border-b-4 border-slate-950;
            box-shadow: 0 6px 20px rgba(0, 0, 51, 0.35);
        }
        .submit-btn:hover   { background: #000044; transform: translateY(-1px); }
        .submit-btn:active  { transform: translateY(3px); border-b-0; box-shadow: none; }

        /* ---- QUEUE SECTION ---- */
        .queue-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-top: 4px; margin-bottom: 10px; padding: 0 4px;
            width: 100%;
        }
        .queue-header h3  { font-size: 17px; font-weight: 900; color: #000044; text-transform: uppercase; letter-spacing: 0.02em; }
        .queue-header span{ font-size: 13px; font-weight: 900; color: #fff; background: #000044; padding: 4px 14px; border-radius: 20px; }

        .queue-list { display: flex; flex-direction: column; gap: 12px; width: 100%; }

        .queue-item {
            background: #fff;
            border: 2px solid #e2e8f0;
            border-radius: 20px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            width: 100%;
        }
        .status-bar {
            width: 6px; height: 46px; border-radius: 4px; flex-shrink: 0;
        }
        .bar-pending  { background: #f59e0b; box-shadow: 0 0 8px #f59e0b; }
        .bar-approved { background: #10b981; box-shadow: 0 0 8px #10b981; }
        .bar-rejected { background: #ef4444; box-shadow: 0 0 8px #ef4444; }

        .q-info { flex: 1; min-width: 0; }
        .q-name { font-size: 16px; font-weight: 900; color: #0f172a; text-transform: uppercase; }
        .q-meta { font-size: 13px; font-weight: 800; color: #475569; margin-top: 5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .q-right { display: flex; flex-direction: column; align-items: flex-end; gap: 8px; flex-shrink: 0; }

        .pill {
            font-size: 11px; font-weight: 900;
            padding: 5px 12px; border-radius: 20px;
            letter-spacing: 0.05em; text-transform: uppercase;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .pill-pending  { background: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }
        .pill-approved { background: #ecfdf5; color: #047857; border: 1px solid #dcfce7; }
        .pill-rejected { background: #fef2f2; color: #b91c1c; border: 1px solid #fee2e2; }

        .odo-btn {
            font-size: 11px; font-weight: 900; color: #0284c7;
            background: #e0f2fe; border: 1px solid #bae6fd;
            border-radius: 10px; padding: 6px 12px;
            cursor: pointer; display: flex; align-items: center; gap: 4px;
            text-transform: uppercase;
        }
        .odo-btn:hover { background: #0284c7; color: #fff; border-color: #0284c7; }

        /* ---- PAGINATION ---- */
        .pagination { display: flex; gap: 12px; margin-top: 10px; width: 100%; }
        .pagination button {
            flex: 1; padding: 14px;
            border: 2.5px solid #cbd5e1;
            border-radius: 16px;
            background: #fff;
            font-family: inherit;
            font-size: 14px; font-weight: 900; color: #000044;
            text-transform: uppercase;
            cursor: pointer;
        }
        .pagination button:hover:not(:disabled) { background: #000044; color: #fff; border-color: #000044; }
        .pagination button:disabled { color: #cbd5e1; background: #f8fafc; border-color: #e2e8f0; cursor: default; }

        /* ---- MODAL POPUP ---- */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0; z-index: 50;
            background: rgba(0, 0, 34, 0.85);
            backdrop-filter: blur(5px);
            align-items: center; justify-content: center;
            padding: 1rem;
        }
        .modal-overlay.open { display: flex; }
        .modal-card {
            background: #fff;
            border-radius: 24px;
            max-width: 380px; width: 100%;
            overflow: hidden;
            border: 2.5px solid #fbbf24;
        }
        .modal-head {
            background: linear-gradient(135deg, #000022 0%, #000044 100%);
            padding: 16px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 2px solid #fbbf24;
        }
        .modal-head-info { display: flex; align-items: center; gap: 8px; }
        .modal-head-info span { width: 10px; height: 10px; border-radius: 50%; background: #22c55e; display: block; }
        .modal-head h3 { font-size: 13px; font-weight: 900; color: #fff; letter-spacing: 0.05em; }
        .modal-close {
            background: none; border: none; color: #cbd5e1;
            font-size: 28px; font-weight: 700; cursor: pointer; line-height: 1;
        }
        .modal-close:hover { color: #fff; }
        .modal-body { padding: 1.5rem; background: #f8fafc; display: flex; justify-content: center; }
        .modal-body img { max-height: 320px; width: 100%; object-fit: contain; border-radius: 14px; border: 2px solid #e2e8f0; }
        .modal-footer { padding: 14px 16px; border-top: 1px solid #e2e8f0; background: #fff; }
        .modal-footer button {
            width: 100%; background: #000033; color: #fff;
            border: none; border-radius: 14px;
            padding: 14px; font-family: inherit;
            font-size: 15px; font-weight: 900; text-transform: uppercase;
            cursor: pointer;
        }

        /* ---- MANUAL CONT ---- */
        .manual-container { display: none; }
        .manual-container.show { display: block; }
        .field-manual input { background: #fff5f5; border-color: #fca5a5; color: #991b1b; }
        .field-manual label { color: #c53030; }
        .field-manual input:focus { border-color: #dc2626; box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.15); }
    </style>
</head>
<body>

<div class="page">

    <div class="header-card fade-in">
        <div class="logo-box">
            <img src="{{ asset('images/logo_lanal.png') }}" alt="Logo Lanal Banten">
        </div>
        <div class="header-text">
            <h1>SI-BBM</h1>
            <p>Pangkalan TNI AL Banten</p>
            <span class="header-badge"><i class="fas fa-shield-alt mr-1"></i> Logistik Intel System</span>
        </div>
    </div>

    <div class="form-card fade-in">
        <div class="form-card-title">
            <i class="fas fa-edit text-blue-900 mr-1"></i> Input permintaan bbm
        </div>

        @if(session('success'))
        <div class="alert alert-success fade-in">
            <i class="fas fa-check-circle text-xl"></i> Permintaan berhasil dikirim!
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error fade-in">
            <i class="fas fa-exclamation-circle text-xl"></i> {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('public.submit') }}" method="POST" enctype="multipart/form-data"
              id="formBbm" onsubmit="return validasiForm(event)" class="flex flex-col gap-4">
            @csrf

            {{-- NAMA PEMOHON --}}
            <div class="field form-group-validate">
                <label for="nama_peminta">Nama pemohon (Pangkat/Korps)</label>
                <input type="text" name="nama_peminta" id="nama_peminta" required
                       placeholder="Contoh: Kopka Sarodi"
                       oninvalid="this.setCustomValidity('Nama pemohon wajib diisi!')"
                       oninput="this.setCustomValidity('')">
            </div>

            {{-- NOMOR LAMBUNG --}}
            <div class="field form-group-validate">
                <label for="alt_id">Nomor lambung / Randis</label>
                <select name="alt_id" id="alt_id" required onchange="updateVehicleDetails()">
                    <option value="" disabled selected>Pilih nomor lambung</option>
                    @foreach($alutsista as $a)
                        <option value="{{ $a->alt_id }}" data-nama="{{ $a->alt_nama }}">{{ $a->alt_nomor }}</option>
                    @endforeach
                    <option value="manual">— Unit luar dinas</option>
                </select>
            </div>

            {{-- NOMOR MANUAL --}}
            <div id="container_nomor_manual" class="manual-container form-group-validate">
                <div class="field field-manual">
                    <label for="alt_nomor_manual">Nomor plat / unit (manual)</label>
                    <input type="text" name="alt_nomor_manual" id="alt_nomor_manual"
                           placeholder="Contoh: B 1234 ABC"
                           oninvalid="this.setCustomValidity('Nomor plat wajib diisi untuk unit luar dinas!')"
                           oninput="this.setCustomValidity('')">
                </div>
            </div>

            {{-- JENIS KENDARAAN --}}
            <div class="field form-group-validate">
                <label for="public_jenis_display">Jenis kendaraan / unit</label>
                <input type="text" id="public_jenis_display" name="jenis_unit_manual" required readonly
                       placeholder="Otomatis terisi setelah pilih lambung">
            </div>

            {{-- BBM & VOLUME --}}
            <div class="grid2">
                <div class="field form-group-validate">
                    <label for="jenis_bbm">BBM / Oli</label>
                    <select name="jenis_bbm" id="jenis_bbm" required>
                        @foreach($bbm as $item)
                            <option value="{{ $item->nama_bbm }}">{{ strtoupper($item->nama_bbm) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field form-group-validate">
                    <label for="jumlah_permintaan">Volume (liter)</label>
                    <input type="number" name="jumlah_permintaan" id="jumlah_permintaan" required
                           placeholder="0" min="1"
                           oninvalid="this.setCustomValidity('Volume wajib diisi, minimal 1 liter!')"
                           oninput="this.setCustomValidity('')"
                           style="text-align:center">
                </div>
            </div>

            {{-- TUJUAN / KEGIATAN --}}
            <div class="field form-group-validate">
                <label for="kegiatan">Tujuan / kegiatan</label>
                <input type="text" name="kegiatan" id="kegiatan" required
                       placeholder="Contoh: Duk logistik / patroli"
                       oninvalid="this.setCustomValidity('Tujuan kegiatan wajib diisi!')"
                       oninput="this.setCustomValidity('')">
            </div>

            {{-- DOKUMENTASI ODOMETER --}}
            <div class="field form-group-validate">
                <label>Dokumentasi odometer</label>
                <div class="file-wrapper">
                    <div class="file-area" id="fileArea">
                        <i class="fas fa-camera"></i>
                        <span>Ambil atau pilih foto odometer</span>
                        <small>JPEG / PNG · Maks. 5 MB</small>
                        <input type="file" name="foto_bukti" id="foto_bukti"
                               accept="image/jpeg,image/png" capture="environment" required
                               onchange="previewImage(this)"
                               oninvalid="this.setCustomValidity('Foto odometer wajib dilampirkan!')"
                               oninput="this.setCustomValidity('')">
                    </div>
                    <div class="preview-bar" id="preview_container">
                        <span><i class="fas fa-check-circle"></i> Bukti Kamera Berhasil Disimpan</span>
                        <img id="image_live_preview" src="#" alt="Preview odometer">
                    </div>
                </div>
            </div>

            {{-- ERROR BANNER --}}
            <div id="notif_error" class="alert alert-error" style="display:none">
                <i class="fas fa-exclamation-triangle"></i> Periksa kembali kolom input yang kosong!
            </div>

            {{-- SUBMIT BUTTON --}}
            <button type="submit" class="submit-btn">
                <i class="fas fa-paper-plane"></i> Kirim permintaan sekarang
            </button>
        </form>
    </div>

    <div>
        <div class="queue-header">
            <h3>Antrean hari ini</h3>
            <span>{{ $riwayat->total() }} unit</span>
        </div>

        <div class="queue-list">
            @forelse($riwayat as $r)
            <div class="queue-item fade-in">
                <div class="status-bar
                    {{ strtoupper($r->status) == 'DISETUJUI' ? 'bar-approved' : (strtoupper($r->status) == 'DITOLAK' ? 'bar-rejected' : 'bar-pending') }}">
                </div>
                <div class="q-info">
                    <p class="q-name">{{ $r->nama_peminta }}</p>
                    <p class="q-meta">
                        {{ $r->alt_id ? $r->alt_nomor : ($r->alt_nomor_manual ?? 'Luar dinas') }}
                        &middot; <span class="text-slate-900 font-bold">{{ str_replace('_', ' ', $r->jenis_bbm) }}</span> {{ number_format($r->jumlah_permintaan, 0) }}L
                    </p>
                </div>
                <div class="q-right">
                    <span class="pill
                        {{ strtoupper($r->status) == 'DISETUJUI' ? 'pill-approved' : (strtoupper($r->status) == 'DITOLAK' ? 'pill-rejected' : 'pill-pending') }}">
                        {{ $r->status == 'PENDING' ? 'Antre' : ucfirst(strtolower($r->status)) }}
                    </span>
                    @if($r->foto_bukti)
                    <button type="button" class="odo-btn"
                            onclick="bukaModal('{{ asset('uploads/foto_bukti/' . $r->foto_bukti) }}', '{{ $r->alt_id ? $r->alt_nomor : ($r->alt_nomor_manual ?? 'Unit') }}')">
                        <i class="fas fa-eye"></i> Lihat Odo
                    </button>
                    @endif
                </div>
            </div>
            @empty
            <p style="font-size:15px;color:#94a3b8;text-align:center;padding:2rem 0;font-weight:700;">Belum ada antrean permintaan hari ini.</p>
            @endforelse
        </div>

        <div class="pagination" style="margin-top:12px">
            @if($riwayat->onFirstPage())
                <button disabled>← Sebelumnya</button>
            @else
                <button onclick="location.href='{{ $riwayat->previousPageUrl() }}'">← Sebelumnya</button>
            @endif

            @if($riwayat->hasMorePages())
                <button onclick="location.href='{{ $riwayat->nextPageUrl() }}'">Berikutnya →</button>
            @else
                <button disabled>Berikutnya →</button>
            @endif
        </div>
    </div>

</div>

<div class="modal-overlay" id="modalFotoKm">
    <div class="modal-card">
        <div class="modal-head">
            <div class="modal-head-info">
                <span></span>
                <h3>FOTO ODOMETER &mdash; <span id="textPlatNomor"></span></h3>
            </div>
            <button class="modal-close" onclick="tutupModal()">&times;</button>
        </div>
        <div class="modal-body">
            <img id="tagImgTargetKm" src="" alt="Foto Odometer">
        </div>
        <div class="modal-footer">
            <button onclick="tutupModal()">Tutup</button>
        </div>
    </div>
</div>

<script>
    /* ---- MODAL FUNCTIONS ---- */
    function bukaModal(url, plat) {
        document.getElementById('tagImgTargetKm').src = url;
        document.getElementById('textPlatNomor').innerText = plat;
        document.getElementById('modalFotoKm').classList.add('open');
    }
    function tutupModal() {
        document.getElementById('modalFotoKm').classList.remove('open');
    }

    /* ---- VEHICLE INTERACTION ---- */
    function updateVehicleDetails() {
        const select   = document.getElementById('alt_id');
        const display  = document.getElementById('public_jenis_display');
        const manualWrap = document.getElementById('container_nomor_manual');
        const manualInput = document.getElementById('alt_nomor_manual');
        const option   = select.options[select.selectedIndex];
        const nama     = option.getAttribute('data-nama');

        if (select.value === 'manual') {
            manualWrap.classList.add('show');
            manualInput.required = true;
            display.readOnly = false;
            display.value = '';
            display.placeholder = 'Ketik jenis kendaraan…';
            display.style.background = '#fff5f5';
            display.style.borderColor = '#fca5a5';
        } else {
            manualWrap.classList.remove('show');
            manualInput.required = false;
            manualInput.value = '';
            display.readOnly = true;
            display.value = nama || 'Data tidak ditemukan';
            display.style.background = '';
            display.style.borderColor = '';
            display.placeholder = 'Otomatis terisi setelah pilih lambung';
        }
    }

    /* ---- STREAM LIVE CAMERA PREVIEW ---- */
    function previewImage(input) {
        const bar     = document.getElementById('preview_container');
        const preview = document.getElementById('image_live_preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                bar.classList.add('show');
                document.getElementById('fileArea').style.borderColor = '#22c55e';
                document.getElementById('fileArea').style.background  = '#f0fdf4';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    /* ---- CUSTOM VALIDATION SCROLL ---- */
    function validasiForm(event) {
        const form  = document.getElementById('formBbm');
        const notif = document.getElementById('notif_error');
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

    /* ---- REFRESH TIMEOUT ---- */
    @if(session('success'))
        setTimeout(() => window.location.reload(true), 800);
    @endif
</script>
</body>
</html>