<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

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

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // 1 user punya banyak laporan
    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }

    // 1 user punya banyak notifikasi
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
