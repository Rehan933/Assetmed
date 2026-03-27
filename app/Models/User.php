<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// tambahkan ini
use App\Models\Penanggung_jawab;
use App\Models\Permintaan_perbaikan;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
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
