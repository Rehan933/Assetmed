<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permintaan_perbaikan extends Model
{
    protected $fillable = [
        'id_aset',
        'tanggal_permintaan',
        'deskripsi',
        'status',
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset');
    }
}
