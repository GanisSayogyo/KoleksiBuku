<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 🔹 Nama tabel
    protected $table = 'users';

    // 🔹 Primary key
    protected $primaryKey = 'id';

    // 🔹 Primary key auto increment
    public $incrementing = true;

    // 🔹 Tipe primary key
    protected $keyType = 'int';

    // 🔹 Tidak pakai created_at & updated_at
    public $timestamps = false;

    // 🔹 Kolom yang boleh diisi
    protected $fillable = [
        'name',
        'email',
        'password',
        'id_google',
        'otp'
    ];

    // 🔹 Kolom yang disembunyikan
    protected $hidden = [
        'password',
    ];
    
    // 🔹 Mapping password ke Laravel Auth
    public function getAuthPassword()
    {
        return $this->PASSWORD;
    }
}