<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanKriteria extends Model
{
    protected $fillable = [
        'pengajuan_id',
        'kriteria_id',
        'jawaban',
        'verifikasi',
        'catatan',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}