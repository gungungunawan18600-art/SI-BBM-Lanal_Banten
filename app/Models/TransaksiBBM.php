<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiBBM extends Model
{
    use HasFactory;

    // Definisikan nama tabel secara eksplisit
    protected $table = 'tbl_transaksi_bbm_masuk'; 
    
    // Definisikan primary key jika tidak menggunakan 'id'
    protected $primaryKey = 'id'; 

    // Definisikan kolom yang dapat diisi (termasuk sp3mdan DO)
    protected $fillable = [
        'jenis_bbm',
        'jumlah_masuk',
        'tanggal_masuk',
        'nomor_sp3m',  // atau 's_p3_m' tergantung database
        'DO',
        'keterangan'
    ];
}