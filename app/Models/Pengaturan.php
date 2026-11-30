<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'batas_aging_stock_hari',
        'nomor_whatsapp',
        'jam_buka_wa',
        'jam_tutup_wa',
    ];

    protected function casts(): array
    {
        return [
            'batas_aging_stock_hari' => 'integer',
        ];
    }
}