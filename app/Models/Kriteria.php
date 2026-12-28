<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $fillable = [
        'nama_kriteria',
        'deskripsi',
        'status',
    ];

    public function pengajuanKriterias()
    {
        return $this->hasMany(PengajuanKriteria::class);
    }
}