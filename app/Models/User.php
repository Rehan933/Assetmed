<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];


    public function penanggungJawab()
    {
        return $this->hasMany(Penanggung_jawab::class, 'id_user');
    }

    public function permintaanPerbaikan()
    {
        return $this->hasMany(Permintaan_perbaikan::class, 'id_user');
    }
}
