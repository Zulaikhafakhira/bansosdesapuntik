<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Penduduk;

class MasyarakatStatusPengajuanController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $penduduk = Penduduk::where('nama', $user->name)->first();

        $pengajuans = collect();

        if ($penduduk) {
            $pengajuans = Pengajuan::with('jenisBantuan')
                ->where('penduduk_id', $penduduk->id)
                ->latest()
                ->get();
        }

        return view(
            'masyarakat.status-pengajuan.index',
            compact('pengajuans', 'penduduk')
        );
    }
}