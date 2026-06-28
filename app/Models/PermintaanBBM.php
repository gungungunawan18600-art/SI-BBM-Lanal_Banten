<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermintaanBbm extends Model
{
    use HasFactory;

    protected $table = 'tbl_permintaan_bbm';
    protected $primaryKey = 'id_permintaan'; // Pastikan primary key-nya benar

    protected $fillable = [
        'nomor_permintaan',
        'nama_peminta',
        'alt_id',
        'alt_nomor_manual',
        'jenis_bbm',
        'jumlah_permintaan',
        'kegiatan',
        'status',
        'tanggal_permintaan'
    ];

    /**
     * RELASI: Setiap permintaan BBM merujuk ke satu Alutsista
     * Ini kabel utama untuk sistem validasi kita
     */
    public function alutsista()
    {
        return $this->belongsTo(Alutsista::class, 'alt_id', 'alt_id');
    }
}