<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriMobil extends Model
{
    protected $table = 'kategori_mobil';

    protected $fillable = ['nama_kategori'];

    public function mobil()
    {
        return $this->hasMany(Mobil::class, 'kategori_id');
    }
}