<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Penduduk;

class MasyarakatDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Mengikuti cara pencarian penduduk dari controller pengajuan
        $penduduk = Penduduk::where('nama', $user->name)->first();

        $jumlahPengajuan = 0;
        $jumlahDiajukan = 0;
        $jumlahDiterima = 0;
        $jumlahDitolak = 0;

        if ($penduduk) {
            $pengajuans = Pengajuan::where(
                'penduduk_id',
                $penduduk->id
            );

            $jumlahPengajuan = (clone $pengajuans)->count();

            $jumlahDiajukan = (clone $pengajuans)
                ->where('status', 'Diajukan')
                ->count();

            $jumlahDiterima = (clone $pengajuans)
                ->where('status', 'Diterima')
                ->count();

            $jumlahDitolak = (clone $pengajuans)
                ->where('status', 'Ditolak')
                ->count();
        }

        return view('masyarakat.dashboard', compact(
            'penduduk',
            'jumlahPengajuan',
            'jumlahDiajukan',
            'jumlahDiterima',
            'jumlahDitolak'
        ));
    }
}
