<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Penduduk;
use App\Models\JenisBantuan;
use App\Models\Kriteria;
use App\Models\PengajuanKriteria;
use Illuminate\Http\Request;

class MasyarakatPengajuanController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $penduduk = Penduduk::where('nama', $user->name)->first();

        $pengajuans = collect();

        if ($penduduk) {
            $pengajuans = Pengajuan::with([
                'jenisBantuan',
                'pengajuanKriterias.kriteria'
            ])
            ->where('penduduk_id', $penduduk->id)
            ->latest()
            ->get();
        }

        return view(
            'masyarakat.pengajuan.index',
            compact('pengajuans', 'penduduk')
        );
    }

    public function create()
    {
        $user = auth()->user();

        $penduduk = Penduduk::where('nama', $user->name)->first();

        if (!$penduduk) {
            return redirect()
                ->route('masyarakat.pengajuan.index')
                ->with(
                    'error',
                    'Data penduduk Anda belum terdaftar. Silakan hubungi admin.'
                );
        }

        $jenisBantuans = JenisBantuan::where('status', 'Aktif')
            ->orderBy('nama_bantuan')
            ->get();

        $kriterias = Kriteria::where('status', 'Aktif')
            ->orderBy('nama_kriteria')
            ->get();

        return view(
            'masyarakat.pengajuan.create',
            compact(
                'penduduk',
                'jenisBantuans',
                'kriterias'
            )
        );
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $penduduk = Penduduk::where('nama', $user->name)->first();

        if (!$penduduk) {
            return redirect()
                ->route('masyarakat.pengajuan.index')
                ->with(
                    'error',
                    'Data penduduk Anda belum terdaftar.'
                );
        }

        $data = $request->validate([
            'jenis_bantuan_id' => [
                'required',
                'exists:jenis_bantuans,id'
            ],

            'tanggal_pengajuan' => [
                'required',
                'date'
            ],

            'alasan' => [
                'required',
                'string'
            ],

            'keterangan' => [
                'nullable',
                'string'
            ],

            'kriteria' => [
                'required',
                'array'
            ],

            'kriteria.*' => [
                'nullable',
                'string',
                'max:255'
            ],
        ]);

        $pengajuan = Pengajuan::create([
            'penduduk_id' => $penduduk->id,
            'jenis_bantuan_id' => $data['jenis_bantuan_id'],
            'tanggal_pengajuan' => $data['tanggal_pengajuan'],
            'status' => 'Diajukan',
            'alasan' => $data['alasan'],
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        foreach ($data['kriteria'] as $kriteriaId => $jawaban) {

            PengajuanKriteria::create([
                'pengajuan_id' => $pengajuan->id,
                'kriteria_id' => $kriteriaId,
                'jawaban' => $jawaban,
                'verifikasi' => 'Menunggu',
            ]);
        }

        return redirect()
            ->route('masyarakat.pengajuan.index')
            ->with(
                'success',
                'Pengajuan bantuan berhasil dikirim.'
            );
    }

    public function show(Pengajuan $pengajuan)
    {
        $user = auth()->user();

        $penduduk = Penduduk::where('nama', $user->name)->first();

        if (!$penduduk || $pengajuan->penduduk_id !== $penduduk->id) {
            abort(403);
        }

        $pengajuan->load([
            'jenisBantuan',
            'pengajuanKriterias.kriteria'
        ]);

        return view(
            'masyarakat.pengajuan.show',
            compact('pengajuan')
        );
    }
}