<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusMobil extends Model
{
    protected $table = 'status_mobil';

    protected $fillable = ['kode', 'nama_status', 'urutan'];

    public function mobil()
    {
        return $this->hasMany(Mobil::class, 'status_id');
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatusMobil::class, 'status_id');
    }
}