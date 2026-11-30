<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoMobil extends Model
{
    protected $table = 'foto_mobil';

    protected $fillable = ['mobil_id', 'path_foto', 'is_utama'];

    protected function casts(): array
    {
        return [
            'is_utama' => 'boolean',
        ];
    }

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }
}