<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobilKeluar extends Model
{
    protected $table = 'mobil_keluar';

    protected $fillable = [
        'mobil_id',
        'pelanggan_id',
        'user_id',
        'tanggal_keluar',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_keluar' => 'date',
        ];
    }

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}