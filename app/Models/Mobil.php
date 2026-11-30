<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobil';

    protected $fillable = [
        'merek_id',
        'kategori_id',
        'status_id',
        'tipe',
        'tahun',
        'warna',
        'nopol',
        'transmisi',
        'bahan_bakar',
        'kilometer',
        'harga_jual',
        'deskripsi',
        'tanggal_masuk',
        'tanggal_siap_dipasarkan',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'kilometer' => 'integer',
            'harga_jual' => 'integer',
            'tanggal_masuk' => 'date',
            'tanggal_siap_dipasarkan' => 'date',
        ];
    }

    public function merek()
    {
        return $this->belongsTo(Merek::class, 'merek_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriMobil::class, 'kategori_id');
    }

    public function status()
    {
        return $this->belongsTo(StatusMobil::class, 'status_id');
    }

    public function foto()
    {
        return $this->hasMany(FotoMobil::class, 'mobil_id');
    }

    public function fotoUtama()
    {
        return $this->hasOne(FotoMobil::class, 'mobil_id')->where('is_utama', true);
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatusMobil::class, 'mobil_id')->orderByDesc('tanggal');
    }

    public function persiapan()
    {
        return $this->hasMany(PersiapanMobil::class, 'mobil_id');
    }

    public function mobilKeluar()
    {
        return $this->hasOne(MobilKeluar::class, 'mobil_id');
    }

    public function pengajuan()
    {
        return $this->hasMany(PengajuanPemasaran::class, 'mobil_id');
    }
}