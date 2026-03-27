<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class penanggung_jawab extends Model
{
    protected $fillable = [
        'id_user',
        'nama_penanggung_jawab',
        'nomor_telepon',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

}
