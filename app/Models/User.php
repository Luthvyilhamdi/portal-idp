<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Tambahkan semua kolom yang bisa diisi
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'role',        // misal: 'admin' atau 'user'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi ke karyawan
    // app/Models/User.php
    public function karyawan()
    {
        return $this->hasOne(Karyawan::class, 'nik', 'username');
    }

}
