<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permintaan_perbaikan extends Model
{
    protected $fillable = [
        'id_user',
        'id_aset',
        'tanggal_permintaan',
        'deskripsi',
        'status_perbaikan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset');
    }

}
