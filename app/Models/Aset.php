<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{

    protected $fillable = [
        'id_kategori',
        'id_lokasi',
        'id_penanggung_jawab',
        'nama_aset',
        'status',
        'nilai_aset',
    ];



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
