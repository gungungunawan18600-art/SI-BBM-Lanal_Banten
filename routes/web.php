<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\OperatorController; 
use App\Http\Controllers\UserController;
use App\Http\Controllers\StokBBMController;
use App\Http\Controllers\AlutsistaController;
use App\Http\Controllers\BBMMasukController;
use App\Http\Controllers\PermintaanBBMController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PemakaianBBMController; // TAMBAHKAN INI

/*
|--------------------------------------------------------------------------
| Web Routes - Lanal Banten Logistics Intelligence
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. PUBLIC ROUTES (Scanner Mobile / Alur Pengajuan Lapangan)
// =========================================================================
Route::get('/', function () {
    return view('welcome');
});

Route::controller(PermintaanBBMController::class)->group(function () {
    Route::get('/scan-bbm', 'publicScanner')->name('public.scan');
    Route::post('/scan-bbm/kirim', 'publicSubmit')->name('public.submit');
});

// =========================================================================
// 2. PROTECTED ROUTES (Sistem Informasi Logistik - Hanya Akses Terautentikasi)
// =========================================================================
Route::middleware(['auth', 'verified'])->group(function () {

    // --- DASHBOARD ANALITIK ---
    Route::get('/dashboard', function () {
        $totalAlutsista = DB::table('tbl_alutsista')->count();
        $pengambilanBBM = DB::table('tbl_transaksi_bbm_masuk')->whereMonth('tanggal_masuk', now()->month)->count();
        $pemakaianBBM = DB::table('tbl_pemakaian_bbm')->count();
        $aktivitasHariIni = DB::table('tbl_transaksi_bbm_masuk')->whereDate('tanggal_masuk', today())->count() + 
                            DB::table('tbl_pemakaian_bbm')->whereDate('waktu', today())->count();

        $grafik_data = DB::table('tbl_pemakaian_bbm')
            ->select(DB::raw('DATE(waktu) as tanggal'), 'jenis_bbm', DB::raw('SUM(volume) as total'))
            ->where('waktu', '>=', now()->subDays(6))
            ->groupBy('tanggal', 'jenis_bbm')
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('dashboard', compact('totalAlutsista', 'pengambilanBBM', 'pemakaianBBM', 'aktivitasHariIni', 'grafik_data'));
    })->name('dashboard');

    // --- MASTER DATA MANAJEMEN ---
    Route::resource('alutsista', AlutsistaController::class);
    Route::resource('operator-spbu', OperatorController::class);
    
    // 🛡️ KUNCI KEAMANAN: Memblokir fungsi Edit & Update pada Inventarisasi Stok secara permanen
    Route::resource('data-bbm', StokBBMController::class)->except([
        'edit', 'update'
    ]);

    // --- MANAJEMEN PROFIL USER ---
    Route::get('/profile', [UserController::class, 'index'])->name('users.index');
    Route::put('/profile/{id_users}', [UserController::class, 'update'])->name('users.update');

    // --- LOGISTIK MASUK (PASOKAN / SUPPLIER) ---
    Route::resource('bbm-masuk', BBMMasukController::class);

    // --- WORKFLOW PERMINTAAN & VERIFIKASI BBM ---
    Route::prefix('permintaan-bbm')->name('permintaan-bbm.')->group(function () {
        Route::get('/', [PermintaanBBMController::class, 'index'])->name('index');
        Route::get('/create', [PermintaanBBMController::class, 'create'])->name('create');
        Route::post('/', [PermintaanBBMController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PermintaanBBMController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PermintaanBBMController::class, 'update'])->name('update');
        Route::delete('/{id}', [PermintaanBBMController::class, 'destroy'])->name('destroy');
        Route::post('/update-status/{id}', [PermintaanBBMController::class, 'updateStatus'])->name('update-status');
    });

    // --- LOGISTIK KELUAR (REALISASI DISTRIBUSI KENDARAAN) ---
    Route::prefix('pemakaian-bbm')->name('pemakaian-bbm.')->group(function () {
        Route::get('/', [PemakaianBBMController::class, 'index'])->name('index');
        Route::delete('/{id}', [PemakaianBBMController::class, 'destroy'])->name('destroy');
    });

    // --- MODUL LAPORAN, IMPORT & EXPORT EXCEL/PDF ---
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/generate-pdf', [LaporanController::class, 'generatePdf'])->name('pdf'); 
        Route::get('/mingguan-pdf', [LaporanController::class, 'generateMingguanPdf'])->name('mingguan-pdf');
        Route::get('/bulanan-pdf', [LaporanController::class, 'generateBulananPdf'])->name('bulanan-pdf');
        Route::get('/export-excel', [LaporanController::class, 'exportExcel'])->name('exportExcel');
        Route::post('/import-excel', [LaporanController::class, 'importExcel'])->name('import');
    });

    // --- API REAL-TIME NOTIFIKASI BACKGROUND WORKER ---
    Route::get('/cek-permintaan-baru', [PermintaanBBMController::class, 'cekNotifBaru']);
});

require __DIR__.'/auth.php';