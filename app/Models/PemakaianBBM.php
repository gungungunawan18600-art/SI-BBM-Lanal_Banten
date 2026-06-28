<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemakaianBBM extends Model
{
    use HasFactory;

    protected $table = 'tbl_pemakaian_bbm'; 
    protected $primaryKey = 'id_pemakaian'; // Disesuaikan dengan query Controller & database

    protected $fillable = [
        'id_permintaan', // Sesuai kunci relasi leftJoin
        'jenis_bbm',
        'volume', 
        'waktu',  
        'kegiatan', 
        'nama_peminta',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'waktu' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}