<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $fillable = [
        'nama_lokasi',
        'kode_lokasi',
        'deskripsi',
    ];

    public function asets()
    {
        return $this->hasMany(Aset::class, 'id_lokasi');
    }
}
