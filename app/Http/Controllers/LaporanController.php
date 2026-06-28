<?php    

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * 1. DASHBOARD LAPORAN (SINKRON DENGAN TABEL REALISASI)
     */
    public function index(Request $request)
    {
        $list_bbm = DB::table('tbl_bbm')->get();
        $jenis = strtoupper($request->get('jenis', 'PERTALITE'));
        $filter = $request->get('filter', 'harian'); 
        
        $tgl_mulai = $request->get('tgl_mulai', date('Y-m-d'));
        $tgl_selesai = $request->get('tgl_selesai', $tgl_mulai);

        if ($request->has('mode_filter')) {
            if ($filter == 'mingguan') {
                $tgl_mulai   = Carbon::parse($tgl_mulai)->startOfWeek()->format('Y-m-d');
                $tgl_selesai = Carbon::parse($tgl_mulai)->endOfWeek()->format('Y-m-d');
            } elseif ($filter == 'bulanan') {
                $tgl_mulai   = Carbon::parse($tgl_mulai)->startOfMonth()->format('Y-m-d');
                $tgl_selesai = Carbon::parse($tgl_mulai)->endOfMonth()->format('Y-m-d');
            }
        }

        $dataRaw = DB::table('tbl_pemakaian_bbm')
            ->join('tbl_permintaan_bbm', 'tbl_pemakaian_bbm.id_permintaan', '=', 'tbl_permintaan_bbm.id_permintaan')
            ->leftJoin('tbl_alutsista', 'tbl_permintaan_bbm.alt_id', '=', 'tbl_alutsista.alt_id')
            ->select(
                'tbl_pemakaian_bbm.*', 
                'tbl_alutsista.alt_nama', 
                'tbl_alutsista.alt_nomor', 
                'tbl_permintaan_bbm.alt_nomor_manual', 
                'tbl_permintaan_bbm.tanggal_penggunaan',
                'tbl_permintaan_bbm.kegiatan',
                'tbl_permintaan_bbm.nama_peminta'
            )
            ->where(DB::raw('UPPER(tbl_pemakaian_bbm.jenis_bbm)'), 'LIKE', '%' . strtoupper($jenis) . '%')
            ->whereBetween(DB::raw('DATE(tbl_pemakaian_bbm.waktu)'), [$tgl_mulai, $tgl_selesai])
            ->orderBy('tbl_pemakaian_bbm.waktu', 'asc') 
            ->get();

        $groupedData = $dataRaw->groupBy(fn($item) => Carbon::parse($item->waktu)->format('d/m'));
        $chartLabels = $groupedData->keys()->toArray();
        $chartValues = $groupedData->map(fn($items) => $items->sum('volume'))->values()->toArray();

        return view('Laporan.index', compact(
            'dataRaw', 'chartLabels', 'chartValues', 'jenis', 'filter', 'tgl_mulai', 'tgl_selesai', 'list_bbm' 
        ));
    }

    /**
     * 2. GENERATE PDF HARIAN (LOGIKA AUTO-RESET NO URUT BULANAN)
     */
    public function generatePdf(Request $request)
    {
        Carbon::setLocale('id');
        $jenis = strtoupper($request->get('jenis'));
        $tgl_mulai = $request->get('tgl_mulai');
        $tgl_selesai = $request->get('tgl_selesai', $tgl_mulai); 

        $start = Carbon::parse($tgl_mulai);
        $end = Carbon::parse($tgl_selesai);
        $dates = [];
        
        $currentNoUrut = 1;
        $currentMonthSign = $start->format('Y-m');

        while ($start->lte($end)) {
            $dateString = $start->format('Y-m-d');
            
            if ($start->format('Y-m') !== $currentMonthSign) {
                $currentNoUrut = 1;
                $currentMonthSign = $start->format('Y-m');
            }

            $resAwal = $this->getBMPDataByDate($dateString, [$jenis]);
            
            $laporanRaw = DB::table('tbl_pemakaian_bbm')
                ->join('tbl_permintaan_bbm', 'tbl_pemakaian_bbm.id_permintaan', '=', 'tbl_permintaan_bbm.id_permintaan')
                ->leftJoin('tbl_alutsista', 'tbl_permintaan_bbm.alt_id', '=', 'tbl_alutsista.alt_id')
                ->where(DB::raw('UPPER(tbl_pemakaian_bbm.jenis_bbm)'), $jenis)
                ->whereDate('tbl_pemakaian_bbm.waktu', $dateString)
                ->select('tbl_pemakaian_bbm.*', 'tbl_permintaan_bbm.*', 'tbl_alutsista.alt_nama', 'tbl_alutsista.alt_nomor')
                ->orderBy('tbl_pemakaian_bbm.waktu', 'asc')
                ->get();

            $laporanWithNo = [];
            foreach ($laporanRaw as $item) {
                $item->no_urut_custom = $currentNoUrut; 
                $laporanWithNo[] = $item;
                $currentNoUrut++; 
            }

            $penerimaan = DB::table('tbl_transaksi_bbm_masuk')
                ->where(DB::raw('UPPER(jenis_bbm)'), $jenis)
                ->whereDate('tanggal_masuk', $dateString)
                ->sum('jumlah_masuk');

            $dates[] = [
                'tanggal' => $dateString,
                'label_tgl' => $start->translatedFormat('d F Y'),
                'hari' => $start->translatedFormat('l'),
                'stok_awal' => $resAwal['awal'][$jenis] ?? 0,
                'laporan' => $laporanWithNo, 
                'penerimaan' => $penerimaan
            ];
            
            $start->addDay();
        }

        $pdf = Pdf::loadView('Laporan.print_harian', compact('dates', 'jenis'));
        return $pdf->setPaper('A4', 'portrait')->stream("Laporan_Harian_$jenis.pdf");
    }

    /**
     * 3. GENERATE PDF MINGGUAN (FIXED: DINAMIS ROMAWI, BULAN, TAHUN)
     */
   public function generateMingguanPdf(Request $request) 
    {
        Carbon::setLocale('id');
        $tgl_input = $request->get('tgl_mulai', date('Y-m-d'));
        $start = Carbon::parse($tgl_input)->startOfWeek(); 
        
        // Logika Kop Penunjuk Minggu, Bulan, Tahun
        $angkaMinggu = ceil($start->day / 7);
        $romawiArr = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V'];
        $mingguRomawi = $romawiArr[$angkaMinggu] ?? 'I';
        $namaBulan = strtoupper($start->translatedFormat('F'));
        $tahun = $start->format('Y');

        $jenisBBM = ['PERTALITE', 'BIO SOLAR', 'PRIMA XP', 'MEDITRAN S40', 'MESRANIA 2T'];
        $weeks = [];
        
        // PERBAIKAN DI SINI: Kirim tanggal mentah asli ('date_raw') ke Blade agar bisa dibaca Carbon dengan aman
        for ($i = 0; $i < 5; $i++) {
            $date = $start->copy()->addDays($i);
            $weeks[] = [
                'label'    => strtoupper($date->translatedFormat('l')),
                'range'    => $date->format('d/m/Y'), // Tetap simpan format tampilan lama
                'date_raw' => $date->format('Y-m-d'), // <-- TAMBAHKAN INI: Format standar ISO yang disukai Carbon
                'is_range' => false,                  // Penanda kalau ini hari tunggal normal
                'data'     => $this->getBMPDataByDate($date->format('Y-m-d'), $jenisBBM)
            ];
        }
        
        $dataSabtu = $this->getBMPDataByDate($start->copy()->addDays(5)->format('Y-m-d'), $jenisBBM);
        $dataMinggu = $this->getBMPDataByDate($start->copy()->addDays(6)->format('Y-m-d'), $jenisBBM);
        
        $gabungan = ['awal' => [], 'terima' => [], 'keluar' => []];
        foreach ($jenisBBM as $j) {
            $gabungan['awal'][$j] = $dataSabtu['awal'][$j];
            $gabungan['terima'][$j] = $dataSabtu['terima'][$j] + $dataMinggu['terima'][$j];
            $gabungan['keluar'][$j] = $dataSabtu['keluar'][$j] + $dataMinggu['keluar'][$j];
        }

        // Sabtu / Minggu digabung
        $weeks[] = [
            'label'    => 'SABTU / MINGGU',
            'range'    => $start->copy()->addDays(5)->format('d/m') . '-' . $start->copy()->addDays(6)->format('d/m/Y'),
            'date_raw' => null,
            'is_range' => true, // Penanda kalau ini range gabungan
            'data'     => $gabungan
        ];
        
        $pdf = Pdf::loadView('Laporan.mingguan_pdf', compact('weeks', 'jenisBBM', 'start', 'mingguRomawi', 'namaBulan', 'tahun'));
        return $pdf->setPaper('A4', 'landscape')->stream('Laporan_Mingguan_BMP.pdf');
    }

    /**
     * 4. GENERATE PDF BULANAN (SINKRON KALENDER ASLI & DINAMIS 4/5 MINGGU)
     */
    public function generateBulananPdf(Request $request)
    {
        Carbon::setLocale('id');
        $tgl_input = $request->get('tgl_mulai', date('Y-m-01')); 
        
        $startOfMonth = Carbon::parse($tgl_input)->startOfMonth();
        $endOfMonth = Carbon::parse($tgl_input)->endOfMonth();
        $jenisBBM = ['PERTALITE', 'BIO SOLAR', 'PRIMA XP', 'MEDITRAN S40', 'MESRANIA 2T'];
        
        $monthlyData = [];
        $currentStart = $startOfMonth->copy();
        $mingguKe = 1;

        while ($currentStart->lte($endOfMonth)) {
            $currentEnd = $currentStart->copy()->endOfWeek();
            if ($currentEnd->gt($endOfMonth)) {
                $currentEnd = $endOfMonth->copy();
            }

            $weeklySummary = ['awal' => [], 'terima' => [], 'keluar' => []];
            foreach ($jenisBBM as $j) {
                $search = strtoupper(trim($j));
                $resAwal = $this->getBMPDataByDate($currentStart->format('Y-m-d'), [$j]);
                $weeklySummary['awal'][$j] = $resAwal['awal'][$j];
                
                $weeklySummary['terima'][$j] = DB::table('tbl_transaksi_bbm_masuk')
                    ->where(DB::raw('UPPER(jenis_bbm)'), $search)
                    ->whereBetween('tanggal_masuk', [$currentStart->format('Y-m-d'), $currentEnd->format('Y-m-d')])
                    ->sum('jumlah_masuk');
                    
                $weeklySummary['keluar'][$j] = DB::table('tbl_pemakaian_bbm')
                    ->where(DB::raw('UPPER(jenis_bbm)'), $search)
                    ->whereBetween(DB::raw('DATE(waktu)'), [$currentStart->format('Y-m-d'), $currentEnd->format('Y-m-d')])
                    ->sum('volume');
            }

            $monthlyData[] = [
                'label' => 'MINGGU KE-' . $mingguKe,
                'range' => $currentStart->format('d/m') . ' S/D ' . $currentEnd->format('d/m/Y'),
                'data'  => $weeklySummary
            ];

            $currentStart = $currentEnd->copy()->addDay();
            $mingguKe++;
        }

        $pdf = Pdf::loadView('Laporan.bulanan_pdf', compact('monthlyData', 'jenisBBM', 'startOfMonth'));
        return $pdf->setPaper('A4', 'landscape')->stream('Laporan_Bulanan_BMP.pdf');
    }

    /**
     * 5. HELPER: HITUNG STOK AWAL, TERIMA, KELUAR BERDASARKAN WAKTU REALISASI
     */
    private function getBMPDataByDate($date, $jenisBBM)
    {
        $results = ['awal' => [], 'terima' => [], 'keluar' => []];
        foreach ($jenisBBM as $j) {
            $search = strtoupper(trim($j));
            
            $masuk_lama = DB::table('tbl_transaksi_bbm_masuk')
                ->where(DB::raw('UPPER(jenis_bbm)'), $search)
                ->where('tanggal_masuk', '<', $date)
                ->sum('jumlah_masuk');
                
            $keluar_lama = DB::table('tbl_pemakaian_bbm')
                ->where(DB::raw('UPPER(jenis_bbm)'), $search)
                ->where(DB::raw('DATE(waktu)'), '<', $date)
                ->sum('volume');
            
            $results['awal'][$j] = $masuk_lama - $keluar_lama;
            
            $results['terima'][$j] = DB::table('tbl_transaksi_bbm_masuk')
                ->where(DB::raw('UPPER(jenis_bbm)'), $search)
                ->whereDate('tanggal_masuk', $date)
                ->sum('jumlah_masuk');
                
            $results['keluar'][$j] = DB::table('tbl_pemakaian_bbm')
                ->where(DB::raw('UPPER(jenis_bbm)'), $search)
                ->whereDate('waktu', $date)
                ->sum('volume');
        }
        return $results;
    }
}