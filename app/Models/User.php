<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan';
    }

    public function riwayatStatusMobil()
    {
        return $this->hasMany(RiwayatStatusMobil::class, 'user_id');
    }

    public function persiapanMobil()
    {
        return $this->hasMany(PersiapanMobil::class, 'user_id');
    }

    public function mobilKeluar()
    {
        return $this->hasMany(MobilKeluar::class, 'user_id');
    }

    public function pengajuanDitangani()
    {
        return $this->hasMany(PengajuanPemasaran::class, 'handled_by');
    }
}