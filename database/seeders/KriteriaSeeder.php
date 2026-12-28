<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        Kriteria::create([
            'nama_kriteria' => 'Tidak Punya Rumah',
            'deskripsi' => 'Masyarakat yang tidak memiliki rumah layak huni.',
            'status' => 'Aktif',
        ]);

        Kriteria::create([
            'nama_kriteria' => 'Tidak Punya Kendaraan',
            'deskripsi' => 'Masyarakat yang tidak memiliki kendaraan pribadi.',
            'status' => 'Aktif',
        ]);

        Kriteria::create([
            'nama_kriteria' => 'Pekerjaan',
            'deskripsi' => 'Kondisi pekerjaan atau mata pencaharian masyarakat.',
            'status' => 'Aktif',
        ]);
    }
}