<!DOCTYPE html> 
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LAPORAN MINGGUAN BMP DARAT</title>
    <style>
        @page {
            size: 13in 8.5in;
            margin: 0.15in 0.25in;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7.5px;
            color: #000;
            margin: 0;
            padding: 0;
            text-transform: uppercase;
            line-height: 1.1;
        }
        
        /* KOP Kedinasan Rata Kiri */
        .header-table { width: 100%; border: none; margin-bottom: 2px; }
        .kop-kiri { font-weight: bold; text-align: left !important; font-size: 8px; line-height: 1.2; }
        
        /* FIX STYLING: Garis bawah tipis tegas khusus untuk Pangkalan TNI AL Banten */
        .kop-border-bawah { border-bottom: 1px solid #000; width: fit-content; padding-bottom: 1px; }
        
        .title { text-align: center; font-weight: bold; font-size: 11px; margin: 3px 0 4px 0; letter-spacing: 0.5px; }
        
        /* TABEL INDIKATOR KOP MENYATU RATAL & HITAM */
        .indicator-table { 
            width: 100%; 
            border-collapse: collapse !important; 
            margin-bottom: 5px; 
        }
        .indicator-table td { 
            border: 1px solid #000000 !important; 
            text-align: center; 
            font-size: 8px; 
            font-weight: bold; 
            padding: 5px; 
        }
        
        /* MAIN TABLE DATA LOGISTIK */
        .main-table { width: 100%; border-collapse: collapse; border: 1.2px solid #000; table-layout: fixed; }
        .main-table th, .main-table td { border: 0.8px solid #000; padding: 3px 3px; vertical-align: middle; }
        .main-table th { background-color: #e8e8e8; font-weight: bold; font-size: 7px; text-align: center; }
        
        .col-no { width: 3%; }
        .col-tgl { width: 14%; }
        .col-uraian { width: 15%; }
        
        .text-left { text-align: left !important; padding-left: 5px !important; }
        .text-right { text-align: right !important; padding-right: 5px !important; }
        .text-center { text-align: center !important; }
        .font-bold { font-weight: bold; }
        .bg-light { background-color: #fafafa; }
        .bg-recap { background-color: #eef2f5; }
        
        .ttd-table { width: 100%; border: none; margin-top: 6px; }
        .ttd-box { font-weight: bold; line-height: 1.3; margin-top: 3px; font-size: 7.5px; }
        .footer-note { font-size: 6px; margin-top: 4px; border-top: 0.5px dotted #999; padding-top: 2px; text-transform: none; font-style: italic; }
    </style>
</head>
<body>

    {{-- 1. KOP DINAS ATAS RATA KIRI - GARIS BAWAH HANYA DI BARIS KEDUA --}}
    <table class="header-table">
        <tr>
            <td width="100%">
                <div class="kop-kiri">
                    <span>KOMANDO DAERAH TNI ANGKATAN LAUT III</span><br>
                    <span class="kop-border-bawah">PANGKALAN TNI ANGKATAN LAUT BANTEN</span>
                </div>
            </td>
        </tr>
    </table>

    <div class="title">LAPORAN MINGGUAN BMP DARAT</div>
    
    {{-- 2. TABEL INDIKATOR KOP MENYATU RATAL & HITAM --}}
    <table class="indicator-table">
        <tr>
            <td width="14%">SATKAL I</td>
            <td width="14%">DISBEKAL</td>
            <td width="14%">SATKAL II</td>
            <td width="14%">DISBEK LANT III</td>
            <td width="14%">SATKAL III</td>
            <td width="14%">LANAL BANTEN</td>
            <td style="background-color: #f1f5f9; width: 16%;">MINGGU: {{ $mingguRomawi }} | {{ $namaBulan }} | {{ $tahun }}</td>
        </tr>
    </table>

    {{-- 3. MAIN TABLE DATA LOGISTIK --}}
    <table class="main-table">
        <thead>
            <tr>
                <th class="col-no" rowspan="2">NO</th>
                <th class="col-tgl" rowspan="2">TANGGAL / HARI</th> 
                <th class="col-uraian" rowspan="2">URAIAN</th>
                <th colspan="{{ count($jenisBBM) }}">JENIS KUANTUM BMP</th>
            </tr>
            <tr>
                @foreach($jenisBBM as $j)
                    <th style="width: auto;">{{ strtoupper($j) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php 
                $rekap_awal = [];
                $rekap_terima = [];
                $rekap_keluar = [];
                foreach($jenisBBM as $j) {
                    $rekap_awal[$j] = 0;
                    $rekap_terima[$j] = 0;
                    $rekap_keluar[$j] = 0;
                }
            @endphp

            @foreach($weeks as $idx => $w)
            @php
                if($idx == 0) {
                    foreach($jenisBBM as $j)
                        $rekap_awal[$j] = $w['data']['awal'][$j] ?? 0;
                }
            @endphp
            
            <tr>
                <td rowspan="5" class="text-center font-bold" style="vertical-align:middle; background:#fafafa;">{{ $idx + 1 }}</td>
                
                <td rowspan="5" class="text-center font-bold" style="vertical-align:middle; font-size:7px; background:#fafafa; padding: 5px 2px;">
                    @if(isset($w['is_range']) && $w['is_range'])
                        SABTU / MINGGU <br>
                        <span style="font-weight:normal; font-size:6.5px; color:#333;">{{ $w['range'] }}</span>
                    @elseif(isset($w['date_raw']) && $w['date_raw'])
                        {{ strtoupper(\Carbon\Carbon::parse($w['date_raw'])->translatedFormat('l')) }}<br>
                        <span style="font-weight:normal; font-size:6.5px; color:#333;">{{ $w['range'] }}</span>
                    @else
                        {{ $w['range'] }}
                    @endif
                </td>
                
                <td class="text-left font-bold">PERSEDIAAN AWAL</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right">{{ number_format($w['data']['awal'][$j] ?? 0) }}</td>
                @endforeach
            </tr>
            
            <tr>
                <td class="text-left">PENERIMAAN</td>
                @foreach($jenisBBM as $j)
                    @php $rekap_terima[$j] += ($w['data']['terima'][$j] ?? 0); @endphp
                    <td class="text-right">{{ number_format($w['data']['terima'][$j] ?? 0) }}</td>
                @endforeach
            </tr>
            
            <tr class="bg-light">
                <td class="text-left font-bold">JUMLAH</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format(($w['data']['awal'][$j] ?? 0) + ($w['data']['terima'][$j] ?? 0)) }}</td>
                @endforeach
            </tr>
            
            <tr>
                <td class="text-left">PENGELUARAN</td>
                @foreach($jenisBBM as $j)
                    @php $rekap_keluar[$j] += ($w['data']['keluar'][$j] ?? 0); @endphp
                    <td class="text-right">{{ number_format($w['data']['keluar'][$j] ?? 0) }}</td>
                @endforeach
            </tr>
            
            <tr class="bg-light">
                <td class="text-left font-bold">PERSEDIAAN AKHIR</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format((($w['data']['awal'][$j] ?? 0) + ($w['data']['terima'][$j] ?? 0)) - ($w['data']['keluar'][$j] ?? 0)) }}</td>
                @endforeach
            </tr>
            @endforeach

            <tr class="bg-recap" style="border-top: 1.2px solid #000;">
                <td colspan="2" rowspan="5" class="font-bold text-center" style="vertical-align:middle; background:#e0e8ef; font-size:7px;">REKAP</td>
                <td class="text-left font-bold">PERS. AWAL</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format($rekap_awal[$j]) }}</td>
                @endforeach
            </tr>
            <tr class="bg-recap">
                <td class="text-left">PENERIMAAN</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format($rekap_terima[$j]) }}</td>
                @endforeach
            </tr>
            <tr class="bg-recap">
                <td class="text-left font-bold">JUMLAH</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format($rekap_awal[$j] + $rekap_terima[$j]) }}</td>
                @endforeach
            </tr>
            <tr class="bg-recap">
                <td class="text-left">PENGELUARAN</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format($rekap_keluar[$j]) }}</td>
                @endforeach
            </tr>
            <tr class="bg-recap">
                <td class="text-left font-bold">PERSEDIAAN AKHIR</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format(($rekap_awal[$j] + $rekap_terima[$j]) - $rekap_keluar[$j]) }}</td>
                @endforeach
            </tr>
        </tbody>
    </table>

    {{-- 4. BAGIAN TANDA TANGAN PEJABAT --}}
    <table class="ttd-table">
        <tr>
            <td width="70%"></td>
            <td width="30%" align="center">
                CILEGON, {{ \Carbon\Carbon::parse($start)->translatedFormat('d F Y') }}<br>
                KOMANDAN LANAL BANTEN,<br><br><br><br>
                <div class="ttd-box">
                    <u>ARIF RAHMAN, S.T., M.Tr.Hanla., M.M.</u><br>
                    KOLONEL LAUT (P) NRP 14831/P
                </div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        * SATUAN DALAM LITER | BMP : BAHAN BAKAR MINYAK DAN PELUMAS
    </div>

</body>
</html>