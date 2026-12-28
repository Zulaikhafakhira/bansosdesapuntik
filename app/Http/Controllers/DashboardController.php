<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\JenisBantuan;
use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;
use App\Models\User;

class DashboardController extends Controller
{
    public function admin()
    {
        $jumlahPenduduk = Penduduk::count();

        $jumlahJenisBantuan = JenisBantuan::count();

        $jumlahPenerima = PenerimaBantuan::count();

        $jumlahPengajuan = Pengajuan::count();

        $jumlahUser = User::count();

        return view('admin.dashboard', compact(
            'jumlahPenduduk',
            'jumlahJenisBantuan',
            'jumlahPenerima',
            'jumlahPengajuan',
            'jumlahUser'
        ));
    }
}