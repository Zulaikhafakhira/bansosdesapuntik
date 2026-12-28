<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $fillable = [
        'penduduk_id',
        'jenis_bantuan_id',
        'tanggal_pengajuan',
        'status',
        'alasan',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function jenisBantuan()
    {
        return $this->belongsTo(JenisBantuan::class);
    }

    public function pengajuanKriterias()
    {
        return $this->hasMany(PengajuanKriteria::class);
    }
}