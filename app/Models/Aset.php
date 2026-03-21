<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{

    protected $fillable = [
        'nama_aset',
        'id_kategori',
        'id_lokasi',
        'id_user',
        'status',
        'nilai_aset',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi');
    }

    public function pemeliharaans()
    {
        return $this->hasMany(Pemeliharaan::class, 'id_aset');
    }

    public function permintaan()
    {
        return $this->hasMany(Permintaan_Perbaikan::class, 'id_aset');
    }
}
