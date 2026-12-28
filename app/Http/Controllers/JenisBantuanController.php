<?php

namespace App\Http\Controllers;

use App\Models\JenisBantuan;
use Illuminate\Http\Request;

class JenisBantuanController extends Controller
{
    public function index()
    {
        $jenisBantuans = JenisBantuan::latest()->get();

        return view('jenis-bantuan.index', compact('jenisBantuans'));
    }

    public function create()
    {
        return view('jenis-bantuan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_bantuan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'nominal' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
        ]);

        JenisBantuan::create($data);

        return redirect()
            ->route('jenis-bantuan.index')
            ->with('success', 'Jenis bantuan berhasil ditambahkan.');
    }

    public function show(JenisBantuan $jenisBantuan)
    {
        return view('jenis-bantuan.show', compact('jenisBantuan'));
    }

    public function edit(JenisBantuan $jenisBantuan)
    {
        return view('jenis-bantuan.edit', compact('jenisBantuan'));
    }

    public function update(Request $request, JenisBantuan $jenisBantuan)
    {
        $data = $request->validate([
            'nama_bantuan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'nominal' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
        ]);

        $jenisBantuan->update($data);

        return redirect()
            ->route('jenis-bantuan.index')
            ->with('success', 'Jenis bantuan berhasil diperbarui.');
    }

    public function destroy(JenisBantuan $jenisBantuan)
    {
        $jenisBantuan->delete();

        return redirect()
            ->route('jenis-bantuan.index')
            ->with('success', 'Jenis bantuan berhasil dihapus.');
    }
}