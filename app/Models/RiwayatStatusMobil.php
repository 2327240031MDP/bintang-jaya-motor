<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatusMobil extends Model
{
    protected $table = 'riwayat_status_mobil';

    protected $fillable = [
        'mobil_id',
        'status_id',
        'user_id',
        'tanggal',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
        ];
    }

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }

    public function status()
    {
        return $this->belongsTo(StatusMobil::class, 'status_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}