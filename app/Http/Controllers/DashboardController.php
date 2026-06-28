<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class BbmController extends Controller
{
    public function index()
{
    // Mengambil jumlah unit dari tabel alutsista
    $totalAlutsista = DB::table('tbl_alutsista')->count();

    // Mengambil jumlah transaksi masuk di bulan berjalan
    $pengambilanBBM = DB::table('tbl_transaksi_bbm_masuk')
        ->whereMonth('tanggal_masuk', now()->month)
        ->whereYear('tanggal_masuk', now()->year)
        ->count();

    // Mengambil total semua transaksi keluar (pemakaian)
    $pemakaianBBM = DB::table('tbl_transaksi_bbm_keluar')->count();

    // Menghitung total aksi (masuk + keluar) khusus hari ini
    $masukHariIni = DB::table('tbl_transaksi_bbm_masuk')->whereDate('tanggal_masuk', today())->count();
    $keluarHariIni = DB::table('tbl_transaksi_bbm_keluar')->whereDate('tanggal_keluar', today())->count();
    $aktivitasHariIni = $masukHariIni + $keluarHariIni;

    return view('dashboard.index', compact(
        'totalAlutsista', 
        'pengambilanBBM', 
        'pemakaianBBM', 
        'aktivitasHariIni'
    ));
}
}