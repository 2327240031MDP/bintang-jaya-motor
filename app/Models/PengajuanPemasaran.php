<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanPemasaran extends Model
{
    protected $table = 'pengajuan_pemasaran';

    protected $fillable = [
        'jenis',
        'mobil_id',
        'nama',
        'kontak',
        'kendaraan_ditawarkan',
        'spesifikasi_opsional',
        'pesan',
        'status',
        'handled_by',
    ];

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }

    public function penanggungJawab()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}