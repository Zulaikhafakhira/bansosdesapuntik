<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisBantuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bantuan',
        'deskripsi',
        'nominal',
        'status',
    ];

    public function penerimaBantuans(): HasMany
    {
        return $this->hasMany(PenerimaBantuan::class);
    }

    public function pengajuans(): HasMany
    {
        return $this->hasMany(Pengajuan::class);
    }
}