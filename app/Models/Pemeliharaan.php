<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeliharaan extends Model
{
    protected $fillable = [
        'id_aset',
        'tanggal_pemeliharaan',
        'jenis_pemeliharaan',
        'deskripsi',
        'biaya_pemeliharaan',
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset');
    }
}
