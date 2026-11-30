<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merek extends Model
{
    protected $table = 'merek';

    protected $fillable = ['nama_merek'];

    public function mobil()
    {
        return $this->hasMany(Mobil::class, 'merek_id');
    }
}