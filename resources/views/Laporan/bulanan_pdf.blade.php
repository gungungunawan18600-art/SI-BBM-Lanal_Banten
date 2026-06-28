<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LAPORAN BULANAN BMP DARAT</title>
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
        
        .header-table { width: 100%; border: none; margin-bottom: 2px; }
        .kop-kiri { font-weight: bold; text-decoration: underline; font-size: 8px; }
        .title { text-align: center; font-weight: bold; font-size: 11px; margin: 3px 0 4px 0; letter-spacing: 0.5px; }
        
        .info-table { width: 100%; border: 0.8px solid #000; border-collapse: collapse; margin-bottom: 5px; }
        .info-table td { border: 0.8px solid #000; padding: 2px 4px; vertical-align: middle; }
        .info-label { font-weight: bold; background-color: #f0f0f0; width: 9%; }
        .info-value { width: 13%; }
        .info-bulan { font-weight: bold; background-color: #f9f9e0; text-align: center; width: 22%; }
        
        .main-table { width: 100%; border-collapse: collapse; border: 1.2px solid #000; table-layout: fixed; }
        .main-table th, .main-table td { border: 0.8px solid #000; padding: 3px 3px; vertical-align: middle; }
        .main-table th { background-color: #e8e8e8; font-weight: bold; font-size: 7px; text-align: center; }
        
        .col-no { width: 3%; }
        .col-minggu { width: 12%; }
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

    <table class="header-table">
        <tr>
            <td class="kop-kiri" width="33%">
                KOMANDO DAERAHTNI ANGKATAN LAUT III<br>
                 PANGKALAN TNI ANGKATAN LAUT BANTEN
            </td>
            <td width="34%"></td>
            <td width="33%"></td>
        </tr>
    </table>

    <div class="title">LAPORAN BULANAN BMP DARAT</div>

    <table class="info-table">
        <tr>
            <td class="info-label">SATKAL I</td>
            <td class="info-value">DISBEKAL</td>
            <td class="info-label">SATKAL II</td>
            <td class="info-value">DISBEK LANT III</td>
            <td class="info-label">SATKAL III</td>
            <td class="info-value">LANAL BANTEN</td>
            <td class="info-bulan">
                BULAN: {{ strtoupper($startOfMonth->translatedFormat('F Y')) }}
            </td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th class="col-no" rowspan="2">NO</th>
                <th class="col-minggu" rowspan="2">MINGGU / PERIODE</th>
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
                // Inisialisasi Rekap Akumulasi Bulanan
                $rekap_awal = [];
                $rekap_terima = [];
                $rekap_keluar = [];
                foreach($jenisBBM as $j) {
                    $rekap_awal[$j] = 0;
                    $rekap_terima[$j] = 0;
                    $rekap_keluar[$j] = 0;
                }
            @endphp

            @foreach($monthlyData as $idx => $w)
            @php
                // Stok Awal Bulan diambil dari stok awal minggu pertama
                if($idx == 0) {
                    foreach($jenisBBM as $j)
                        $rekap_awal[$j] = $w['data']['awal'][$j] ?? 0;
                }
                // Akumulasi total terima dan keluar selama sebulan
                foreach($jenisBBM as $j) {
                    $rekap_terima[$j] += ($w['data']['terima'][$j] ?? 0);
                    $rekap_keluar[$j] += ($w['data']['keluar'][$j] ?? 0);
                }
            @endphp
            
            <tr>
                <td rowspan="5" class="text-center font-bold" style="vertical-align:middle; background:#fafafa;">{{ $idx + 1 }}</td>
                <td rowspan="5" class="text-center" style="vertical-align:middle; font-size:6.5px;">
                    <strong>{{ $w['label'] }}</strong><br>
                    {{ $w['range'] }}
                </td>
                <td class="text-left font-bold">PERSEDIAAN AWAL</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right">{{ number_format($w['data']['awal'][$j] ?? 0) }}</td>
                @endforeach
            </tr>
            
            <tr>
                <td class="text-left">PENERIMAAN</td>
                @foreach($jenisBBM as $j)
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

            {{-- BAGIAN REKAP TOTAL SATU BULAN --}}
            <tr class="bg-recap" style="border-top: 1.2px solid #000;">
                <td colspan="2" rowspan="5" class="font-bold text-center" style="vertical-align:middle; background:#e0e8ef; font-size:7px;">REKAPITULASI BULANAN</td>
                <td class="text-left font-bold">PERSEDIAAN AWAL BULAN</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format($rekap_awal[$j]) }}</td>
                @endforeach
            </tr>
            <tr class="bg-recap">
                <td class="text-left">TOTAL PENERIMAAN</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format($rekap_terima[$j]) }}</td>
                @endforeach
            </tr>
            <tr class="bg-recap">
                <td class="text-left font-bold">JUMLAH TOTAL</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format($rekap_awal[$j] + $rekap_terima[$j]) }}</td>
                @endforeach
            </tr>
            <tr class="bg-recap">
                <td class="text-left">TOTAL PENGELUARAN</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format($rekap_keluar[$j]) }}</td>
                @endforeach
            </tr>
            <tr class="bg-recap">
                <td class="text-left font-bold">PERSEDIAAN AKHIR BULAN</td>
                @foreach($jenisBBM as $j)
                    <td class="text-right font-bold">{{ number_format(($rekap_awal[$j] + $rekap_terima[$j]) - $rekap_keluar[$j]) }}</td>
                @endforeach
            </tr>
        </tbody>
    </table>

    <table class="ttd-table">
        <tr>
            <td width="70%"></td>
            <td width="30%" align="center">
                CILEGON, {{ $startOfMonth->endOfMonth()->translatedFormat('d F Y') }}<br>
                KOMANDAN LANAL BANTEN,<br><br><br><br>
                <div class="ttd-box">
                    <u>ARIF RAHMAN, S.T., M.Tr.Hanla., M.M.</u><br>
                    KOLONEL LAUT (P) NRP 14831/P
                </div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        * Satuan dalam Liter | Laporan ini dihasilkan otomatis oleh Sistem Informasi BBM Lanal Banten
    </div>

</body>
</html>