<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class penanggung_jawab extends Model
{
    protected $fillable = [
        'id_user',
        'id_aset',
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
