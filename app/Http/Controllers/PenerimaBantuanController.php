<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PenerimaBantuan;
use App\Models\Penduduk;
use App\Models\JenisBantuan;
use Illuminate\Http\Request;

class PenerimaBantuanController extends Controller
{
    
    public function index()
    {
    $penerimaBantuans = PenerimaBantuan::with([
        'penduduk',
        'jenisBantuan'
    ])
    ->latest()
    ->paginate(10);

    $jumlahPenerima = PenerimaBantuan::count();

    $jumlahDiterima = PenerimaBantuan::where(
        'status', 'Diterima'
    )->count();

    $jumlahMenunggu = PenerimaBantuan::where(
        'status', 'Menunggu'
    )->count();

    $jumlahDitolak = PenerimaBantuan::where(
        'status', 'Ditolak'
    )->count();

    $jenisBantuans = JenisBantuan::all();

    return view('petugas.penerima-bantuan.index', compact(
        'penerimaBantuans',
        'jumlahPenerima',
        'jumlahDiterima',
        'jumlahMenunggu',
        'jumlahDitolak',
        'jenisBantuans'
    ));
}

    public function create()
    {
        $penduduk = Penduduk::orderBy('nama')->get();
        $jenisBantuan = JenisBantuan::all();

        return view('petugas.penerima-bantuan.create', compact(
            'penduduk',
            'jenisBantuan'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'penduduk_id' => 'required|exists:penduduks,id',
            'jenis_bantuan_id' => 'required|exists:jenis_bantuans,id',
            'tanggal_terima' => 'required|date',
            'status' => 'required|in:Menunggu,Diterima,Ditolak',
            'keterangan' => 'nullable|string',
        ]);

        PenerimaBantuan::create($validated);

        return redirect()
            ->route('penerima-bantuan.index')
            ->with('success', 'Data penerima bantuan berhasil ditambahkan.');
    }

    public function show(PenerimaBantuan $penerimaBantuan)
    {
        $penerimaBantuan->load([
            'penduduk',
            'jenisBantuan'
        ]);

        return view('petugas.penerima-bantuan.show', compact(
            'penerimaBantuan'
        ));
    }

    public function edit(PenerimaBantuan $penerimaBantuan)
    {
        $penduduk = Penduduk::orderBy('nama')->get();
        $jenisBantuan = JenisBantuan::all();

        return view('petugas.penerima-bantuan.edit', compact(
            'penerimaBantuan',
            'penduduk',
            'jenisBantuan'
        ));
    }

    public function update(
        Request $request,
        PenerimaBantuan $penerimaBantuan
    ) {
        $validated = $request->validate([
            'penduduk_id' => 'required|exists:penduduks,id',
            'jenis_bantuan_id' => 'required|exists:jenis_bantuans,id',
            'tanggal_terima' => 'required|date',
            'status' => 'required|in:Menunggu,Diterima,Ditolak',
            'keterangan' => 'nullable|string',
        ]);

        $penerimaBantuan->update($validated);

        return redirect()
            ->route('penerima-bantuan.index')
            ->with('success', 'Data penerima bantuan berhasil diperbarui.');
    }

    public function destroy(PenerimaBantuan $penerimaBantuan)
    {
        $penerimaBantuan->delete();

        return redirect()
            ->route('penerima-bantuan.index')
            ->with('success', 'Data penerima bantuan berhasil dihapus.');
    }
}