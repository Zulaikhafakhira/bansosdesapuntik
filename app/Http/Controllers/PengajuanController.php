<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Penduduk;
use App\Models\JenisBantuan;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $pengajuans = Pengajuan::with([
            'penduduk',
            'jenisBantuan'
        ])->latest()->get();

        if (request()->is('petugas/*')) {
            return view(
                'petugas.pengajuan.index',
                compact('pengajuans')
            );
        }

        return view(
            'pengajuan.index',
            compact('pengajuans')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $penduduks = Penduduk::orderBy('nama')->get();

        $jenisBantuans = JenisBantuan::where(
            'status',
            'Aktif'
        )->orderBy('nama_bantuan')->get();


        if (request()->is('petugas/*')) {

            return view(
                'petugas.pengajuan.create',
                compact(
                    'penduduks',
                    'jenisBantuans'
                )
            );
        }


        return view(
            'pengajuan.create',
            compact(
                'penduduks',
                'jenisBantuans'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $data = $request->validate([

            'penduduk_id' => [
                'required',
                'exists:penduduks,id'
            ],

            'jenis_bantuan_id' => [
                'required',
                'exists:jenis_bantuans,id'
            ],

            'tanggal_pengajuan' => [
                'required',
                'date'
            ],

            'status' => [
                'required',
                'in:Diajukan,Diproses,Diterima,Ditolak'
            ],

            'alasan' => [
                'nullable',
                'string'
            ],

            'keterangan' => [
                'nullable',
                'string'
            ],
        ]);


        Pengajuan::create($data);


        if (request()->is('petugas/*')) {

            return redirect()
                ->route('petugas.pengajuan.index')
                ->with(
                    'success',
                    'Pengajuan bantuan berhasil ditambahkan.'
                );
        }


        return redirect()
            ->route('pengajuan.index')
            ->with(
                'success',
                'Pengajuan bantuan berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(Pengajuan $pengajuan)
    {
        $pengajuan->load([
            'penduduk',
            'jenisBantuan'
        ]);


        if (request()->is('petugas/*')) {

            return view(
                'petugas.pengajuan.show',
                compact('pengajuan')
            );
        }


        return view(
            'pengajuan.show',
            compact('pengajuan')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Pengajuan $pengajuan)
    {
        $penduduks = Penduduk::orderBy('nama')->get();

        $jenisBantuans = JenisBantuan::orderBy(
            'nama_bantuan'
        )->get();


        if (request()->is('petugas/*')) {

            return view(
                'petugas.pengajuan.edit',
                compact(
                    'pengajuan',
                    'penduduks',
                    'jenisBantuans'
                )
            );
        }


        return view(
            'pengajuan.edit',
            compact(
                'pengajuan',
                'penduduks',
                'jenisBantuans'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Pengajuan $pengajuan
    ) {

        $data = $request->validate([

            'penduduk_id' => [
                'required',
                'exists:penduduks,id'
            ],

            'jenis_bantuan_id' => [
                'required',
                'exists:jenis_bantuans,id'
            ],

            'tanggal_pengajuan' => [
                'required',
                'date'
            ],

            'status' => [
                'required',
                'in:Diajukan,Diproses,Diterima,Ditolak'
            ],

            'alasan' => [
                'nullable',
                'string'
            ],

            'keterangan' => [
                'nullable',
                'string'
            ],
        ]);


        $pengajuan->update($data);


        if (request()->is('petugas/*')) {

            return redirect()
                ->route('petugas.pengajuan.index')
                ->with(
                    'success',
                    'Pengajuan bantuan berhasil diperbarui.'
                );
        }


        return redirect()
            ->route('pengajuan.index')
            ->with(
                'success',
                'Pengajuan bantuan berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(Pengajuan $pengajuan)
    {
        $pengajuan->delete();


        if (request()->is('petugas/*')) {

            return redirect()
                ->route('petugas.pengajuan.index')
                ->with(
                    'success',
                    'Pengajuan bantuan berhasil dihapus.'
                );
        }


        return redirect()
            ->route('pengajuan.index')
            ->with(
                'success',
                'Pengajuan bantuan berhasil dihapus.'
            );
    }
}