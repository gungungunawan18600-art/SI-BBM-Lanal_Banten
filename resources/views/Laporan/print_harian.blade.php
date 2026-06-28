<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LAPORAN HARIAN BBM - {{ strtoupper($jenis) }}</title>
    <style>
        @page {
            size: 8.5in 13in; /* Ukuran F4 / Folio */
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            text-transform: uppercase;
            font-size: 10px;
            color: #000;
            margin: 0;
            background-color: #fff;
        }
        .page-wrapper {
            padding: 0.7cm;
            position: relative;
            min-height: 12in;
        }
        .page-break {
            page-break-after: always;
        }
        .form-code {
            float: right;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
        }
        .kop-surat {
            font-weight: bold;
            border-bottom: 2px solid #000;
            display: inline-block;
            line-height: 1.3;
        }
        .title {
            text-align: center;
            margin: 15px 0;
            width: 100%;
        }
        .title h4 {
            text-decoration: underline;
            margin: 5px 0 0 0;
            font-size: 13px;
            font-weight: bold;
        }
        .info-box {
            border: 1.5px solid #000;
            padding: 8px;
            min-height: 60px;
            font-weight: bold;
            line-height: 1.4;
            font-size: 10px;
        }
        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            table-layout: fixed;
            border: 1.5px solid #000;
        }
        table.main-table th, table.main-table td {
            border: 1px solid #000;
            padding: 5px 3px;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
        }
        table.main-table th {
            background: #f0f0f0;
            font-weight: bold;
            font-size: 9px;
        }
        
        /* FOOTER REKAP SESUAI FOTO WHATSAPP */
        .footer-container {
            width: 100%;
            margin-top: 20px;
        }
        .rekap-stok {
            width: 350px;
            float: left;
            margin-top: 10px;
        }
        .rekap-stok table {
            width: 100%;
            border: none;
        }
        .rekap-stok td {
            padding: 4px 0;
            font-weight: bold;
            font-size: 11px;
            text-align: left;
        }
        .rekap-label { width: 180px; }
        .rekap-titik { width: 20px; text-align: center !important; }
        .rekap-value { text-align: right !important; padding-right: 50px !important; }

        .ttd-box {
            float: right;
            width: 250px;
            text-align: center;
            margin-top: 20px;
        }
        .ttd-space { height: 60px; }
        .underline { text-decoration: underline; font-weight: bold; }
    </style>
</head>
<body>

    @php
        // Teknik Base64 agar Logo Muncul Terus
        $logoPath = public_path('images/logo_AL.jpg');
        if(file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $imgData = file_get_contents($logoPath);
            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($imgData);
        } else {
            $base64 = null;
        }
    @endphp

    @foreach($dates as $key => $item)
    <div class="page-wrapper {{ $key < count($dates) - 1 ? 'page-break' : '' }}">
        
        <div class="form-code">
            BENTUK    : 32-0220<br>
            HALAMAN   : SATU<br>
            LEMBAR KE : SATU
        </div>
        <div class="kop-surat">
            KOMANDO DAERAH TNI ANGKATAN LAUT III<br>
            PANGKALAN TNI ANGKATAN LAUT BANTEN
        </div>

        <div class="title">
            @if($base64)
                <img src="{{ $base64 }}" style="width: 70px; height: auto;">
            @endif
            <h4>BUKTI PENGELUARAN HARIAN BBM</h4>
        </div>

        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 50%; padding-right: 5px;">
                    <div class="info-box">
                        SATKAL I &nbsp;: DISBEKAL<br>
                        SATKAL II : DISBEK KODAERAL III<br>
                        SATKAL III: LANAL BANTEN<br>
                        POMPA/BUNKER: SPBU LANAL BANTEN
                    </div>
                </td>
                <td style="width: 50%; padding-left: 5px;">
                    <div class="info-box">
                        HARI &nbsp;&nbsp;&nbsp;: {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('l') }}<br>
                        TANGGAL : {{ date('d/m/Y', strtotime($item['tanggal'])) }}<br>
                        JENIS &nbsp;&nbsp;: {{ strtoupper($jenis) }}
                    </div>
                </td>
            </tr>
        </table>

        <table class="main-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 30px;">NO</th>
                    <th colspan="2">PEMAKAI BBM / UNIT</th>
                    <th rowspan="2" style="width: 45px;">NO.<br>URUT</th>
                    <th rowspan="2" style="width: 65px;">RAN<br>DINAS</th>
                    <th rowspan="2" style="width: 65px;">RAN NON<br>DINAS</th>
                    <th rowspan="2">NAMA PENERIMA</th>
                    <th rowspan="2">KEGIATAN / KETERANGAN</th>
                </tr>
                <tr>
                    <th style="width: 100px;">KENDARAAN</th>
                    <th style="width: 110px;">NOMOR LAMBUNG</th>
                </tr>
            </thead>
            <tbody>
                @php  
                    $total_dinas = 0;  
                    $total_non_dinas = 0; 
                @endphp 
                @forelse($item['laporan'] as $idx => $data) 
                <tr> 
                    <td>{{ $idx + 1 }}</td> 
                    <td>{{ $data->alt_nama ? $data->alt_nama : 'RAN NON DINAS' }}</td> 
                    <td style="font-weight: bold;"> 
                        @if($data->alt_nomor) 
                            AL {{ $data->alt_nomor }} III 
                        @else 
                            {{ $data->alt_nomor_manual ?? '-' }} 
                        @endif 
                    </td> 
                    <td style="font-weight: bold;">{{ str_pad($data->no_urut_bulanan ?? ($idx+1), 2, '0', STR_PAD_LEFT) }}</td> 
                    <td>
                        @if($data->alt_nomor) 
                            {{ number_format(abs($data->volume)) }} 
                            @php $total_dinas += abs($data->volume); @endphp 
                        @else - @endif
                    </td> 
                    <td>
                        @if(!$data->alt_nomor) 
                            {{ number_format(abs($data->volume)) }} 
                            @php $total_non_dinas += abs($data->volume); @endphp 
                        @else - @endif
                    </td> 
                    <td style="text-align: left;">{{ $data->nama_peminta }}</td> 
                    <td style="text-align: left; font-size: 8px;">{{ $data->kegiatan }}</td> 
                </tr> 
                @empty 
                <tr><td colspan="8" style="padding: 15px;">--- DATA TIDAK DITEMUKAN ---</td></tr> 
                @endforelse 

                {{-- Baris pelengkap s/d 12 baris --}}
                @for($i = count($item['laporan']); $i < 12; $i++) 
                <tr style="height: 26px;">
                    <td>{{ $i + 1 }}</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td><td></td> 
                </tr> 
                @endfor 

                <tr style="font-weight: bold; background: #f0f0f0;">
                    <td colspan="4" style="text-align: right; padding-right: 10px;">JML</td>
                    <td>{{ number_format($total_dinas) }}</td>
                    <td>{{ number_format($total_non_dinas) }}</td>
                    <td colspan="2"></td> 
                </tr>
            </tbody>
        </table>

        <div class="footer-container">
            {{-- REKAP STOK SESUAI FOTO WA --}}
            <div class="rekap-stok">
                <table>
                    <tr>
                        <td class="rekap-label">PERSEDIAAN AWAL</td>
                        <td class="rekap-titik">:</td>
                        <td class="rekap-value">{{ number_format($item['stok_awal']) }}</td>
                    </tr>
                    <tr>
                        <td class="rekap-label">PENERIMAAN</td>
                        <td class="rekap-titik">:</td>
                        <td class="rekap-value">{{ number_format($item['penerimaan']) }}</td>
                    </tr>
                    <tr>
                        <td class="rekap-label">JUMLAH</td>
                        <td class="rekap-titik">:</td>
                        <td class="rekap-value">{{ number_format($item['stok_awal'] + $item['penerimaan']) }}</td>
                    </tr>
                    <tr>
                        <td class="rekap-label">PENGELUARAN</td>
                        <td class="rekap-titik">:</td>
                        <td class="rekap-value">{{ number_format($total_dinas + $total_non_dinas) }}</td>
                    </tr>
                    <tr style="border-top: 1px solid #000;">
                        <td class="rekap-label">PERSEDIAAN AKHIR</td>
                        <td class="rekap-titik">:</td>
                        <td class="rekap-value">{{ number_format(($item['stok_awal'] + $item['penerimaan']) - ($total_dinas + $total_non_dinas)) }}</td>
                    </tr>
                </table>
            </div>

            <div class="ttd-box">
                CILEGON, {{ date('d/m/Y', strtotime($item['tanggal'])) }}<br>
                KOMANDAN LANAL BANTEN,<br>
                <div class="ttd-space"></div>
                <div class="underline">ARIF RAHMAN, S.T., M.Tr.Hanla., M.M.</div>
                KOLONEL LAUT (P) NRP 14831/P
            </div>
        </div>

    </div>
    @endforeach

</body>
</html>