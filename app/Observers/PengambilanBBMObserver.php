<?php

namespace App\Observers;

use App\Models\PengambilanBBM;
use Illuminate\Support\Facades\DB;

class PengambilanBBMObserver
{
    // Fungsi ini jalan OTOMATIS setelah data transaksi masuk disimpan
    public function created(PengambilanBBM $pengambilan)
    {
        DB::table('tbl_stok_bbm')
            ->where('jenis_bbm', $pengambilan->jenis_bbm)
            ->increment('stock_akhir', $pengambilan->jumlah_masuk);
    }

    // Fungsi ini jalan OTOMATIS jika data transaksi dihapus (Stok berkurang lagi)
    public function deleted(PengambilanBBM $pengambilan)
    {
        DB::table('tbl_stok_bbm')
            ->where('jenis_bbm', $pengambilan->jenis_bbm)
            ->decrement('stock_akhir', $pengambilan->jumlah_masuk);
    }
}