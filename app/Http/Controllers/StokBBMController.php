<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokBBMController extends Controller
{
    public function index()
    {
        // 1. Ambil data rekap stok saat ini (Untuk Tabel & Grafik Batang Tab 2)
        $stok = DB::table('tbl_stok_bbm')
            ->select(
                'id_stok', 'jenis_bbm', 'stock_akhir as sisa_stok_saat_ini',
                DB::raw('(SELECT SUM(jumlah_masuk) FROM tbl_transaksi_bbm_masuk 
                          WHERE tbl_transaksi_bbm_masuk.jenis_bbm = tbl_stok_bbm.jenis_bbm 
                          AND MONTH(tanggal_masuk) = MONTH(CURRENT_DATE()) 
                          AND YEAR(tanggal_masuk) = YEAR(CURRENT_DATE())) as masuk_bulan_ini'),
                DB::raw('(SELECT SUM(volume) FROM tbl_pemakaian_bbm 
                          WHERE tbl_pemakaian_bbm.jenis_bbm = tbl_stok_bbm.jenis_bbm 
                          AND MONTH(waktu) = MONTH(CURRENT_DATE()) 
                          AND YEAR(waktu) = YEAR(CURRENT_DATE())) as keluar_bulan_ini')
            )
            ->orderBy('jenis_bbm', 'asc')
            ->get();

        // 2. Ambil data historis pemasukan bulanan tahun berjalan (Untuk Grafik Garis Tren Tab 3)
        $tren_masuk = DB::table('tbl_transaksi_bbm_masuk')
            ->select(DB::raw('MONTH(tanggal_masuk) as bulan'), DB::raw('SUM(jumlah_masuk) as total'))
            ->whereYear('tanggal_masuk', date('Y'))
            ->groupBy(DB::raw('MONTH(tanggal_masuk)'))
            ->pluck('total', 'bulan')
            ->all();

        // 3. Ambil data historis pemakaian bulanan tahun berjalan (Untuk Grafik Garis Tren Tab 3)
        $tren_keluar = DB::table('tbl_pemakaian_bbm')
            ->select(DB::raw('MONTH(waktu) as bulan'), DB::raw('SUM(volume) as total'))
            ->whereYear('waktu', date('Y'))
            ->groupBy(DB::raw('MONTH(waktu)'))
            ->pluck('total', 'bulan')
            ->all();

        // 4. Mapping data ke dalam array 12 bulan (Jan - Des) agar presisi dibaca Chart.js
        $chart_masuk = [];
        $chart_keluar = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart_masuk[] = $tren_masuk[$m] ?? 0;
            $chart_keluar[] = $tren_keluar[$m] ?? 0;
        }

        // Kirim semua variabel ke view
        return view('StokBBM.index', compact('stok', 'chart_masuk', 'chart_keluar'));
    }
}