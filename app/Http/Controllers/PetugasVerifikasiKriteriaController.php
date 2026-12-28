<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Kriteria;

class PetugasVerifikasiKriteriaController extends Controller
{
    public function index()
    {
        $pengajuans = Pengajuan::with([
            'penduduk',
            'jenisBantuan'
        ])
        ->whereIn('status', [
            'Diajukan',
            'Diproses'
        ])
        ->latest()
        ->get();

        $kriterias = Kriteria::where('status', 'Aktif')
            ->orderBy('nama_kriteria')
            ->get();

        return view(
            'petugas.verifikasi-kriteria.index',
            compact(
                'pengajuans',
                'kriterias'
            )
        );
    }
}