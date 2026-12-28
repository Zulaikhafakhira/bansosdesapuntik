<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $jumlahPenduduk = Penduduk::count();

        $jumlahPenerima = PenerimaBantuan::count();

        $jumlahPengajuan = Pengajuan::count();

        $pengajuanMenunggu = Pengajuan::where('status', 'Diajukan')
            ->count();

        return view('petugas.dashboard', compact(
            'jumlahPenduduk',
            'jumlahPenerima',
            'jumlahPengajuan',
            'pengajuanMenunggu'
        ));
    }
}