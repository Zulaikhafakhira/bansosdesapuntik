<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaBantuan extends Model
{
    protected $fillable = [
        'penduduk_id',
        'jenis_bantuan_id',
        'tanggal_terima',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_terima' => 'date',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function jenisBantuan()
    {
        return $this->belongsTo(JenisBantuan::class);
    }
}