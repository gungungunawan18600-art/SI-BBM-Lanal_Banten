<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alutsista extends Model
{
    use HasFactory;

    protected $table = 'tbl_alutsista'; 

    protected $primaryKey = 'alt_id';

    protected $fillable = [
        'unit_id', // <--- TAMBAHKAN INI agar relasi bisa disimpan
        'alt_nomor',
        'alt_nama',
        'alt_pemegang',
        'alt_hp',
        'alt_posisi',
        'alt_keterangan',
    ];

    /**
     * Relasi ke model Unit (tbl_units)
     */
    public function unit()
    {
        // Alutsista ini milik salah satu Unit/Kategori
        // Pastikan model Unit sudah dibuat dengan primaryKey 'id_unit'
        return $this->belongsTo(Unit::class, 'unit_id', 'id_unit');
    }
}