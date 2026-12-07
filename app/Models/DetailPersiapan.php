<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPersiapan extends Model
{
    protected $table = 'detail_persiapan';

    protected $fillable = [
        'persiapan_id',
        'jenis_tindakan',
        'keterangan',
        'biaya',
    ];

    protected function casts(): array
    {
        return [
            'biaya' => 'integer',
        ];
    }

    public function persiapan()
    {
        return $this->belongsTo(PersiapanMobil::class, 'persiapan_id');
    }
}