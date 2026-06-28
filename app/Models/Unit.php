<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    // Arahkan ke nama tabel baru yang kita ganti tadi
    protected $table = 'tbl_units'; 

    // Tentukan Primary Key karena kita tidak pakai 'id' (tapi 'id_unit')
    protected $primaryKey = 'id_unit';

    // Kolom yang boleh diisi
    protected $fillable = [
        'name', 
        'type', 
        'max_capacity_ltr'
    ];

    // Relasi ke Alutsista (Satu kategori punya banyak kendaraan)
    public function alutsista()
    {
        return $this->hasMany(Alutsista::class, 'unit_id', 'id_unit');
    }
}