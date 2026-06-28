<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockBBM extends Model
{
    protected $table = 'tbl_stok_bbm';
    
    // NONAKTIFKAN TIMESTAMP jika tabel tidak punya created_at/updated_at
    public $timestamps = false;
    
    protected $fillable = [
        'jenis_bbm',
        'stock_akhir'
    ];
}