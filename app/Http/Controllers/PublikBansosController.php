<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;
use App\Models\JenisBantuan;
use App\Models\PenerimaBantuan;

class PublikBansosController extends Controller
{
    // DATA MASYARAKAT
   
public function dataMasyarakat(Request $request)
{
    $request->validate([
        'nik' => 'nullable|digits:16',
    ]);

    $penduduk = null;

    if ($request->filled('nik')) {

        $nik = trim($request->nik);

        $penduduk = Penduduk::where('nik', $nik)->first();
    }

    return view(
        'publik.data-masyarakat',
        compact('penduduk')
    );
}



    // INFORMASI BANTUAN
    public function informasiBantuan()
    {
        $bantuan = JenisBantuan::all();

        return view('publik.informasi-bantuan', compact('bantuan'));
    }


    // CEK BANSOS
   
public function cekBansos(Request $request)
{
    $request->validate([
        'nik' => 'nullable|digits:16',
    ]);

    $penduduk = null;
    $penerima = collect();

    if ($request->filled('nik')) {

        $penduduk = Penduduk::where(
            'nik',
            trim($request->nik)
        )->first();

        if ($penduduk) {

            $penerima = PenerimaBantuan::with('jenisBantuan')
                ->where('penduduk_id', $penduduk->id)
                ->get();

        }
    }

    return view(
        'publik.cek-bansos',
        compact('penduduk', 'penerima')
    );
}

}