<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BBMMasuk extends Model
{
    // Arahkan ke tabel yang benar
    protected $table = 'tbl_transaksi_bbm_masuk'; 

    // WAJIB: Masukkan SEMUA kolom yang ada di form ke sini
    protected $fillable = [
        'jenis_bbm', 
        'jumlah_masuk', 
        'tanggal_masuk', 
        'nomor_sp3m', 
        'DO', 
        'keterangan'
    ];
}