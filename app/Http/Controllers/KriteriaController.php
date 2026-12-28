<?php

namespace App\Http\Controllers;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    // Menampilkan semua data kriteria
    public function index()
    {
        $kriterias = Kriteria::latest()->get();

        return view('kriteria.index', compact('kriterias'));
    }

    // Menampilkan halaman tambah kriteria
    public function create()
    {
        return view('kriteria.create');
    }

    // Menyimpan data kriteria
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kriteria' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
        ]);

        Kriteria::create($data);

        return redirect()
            ->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    // Menampilkan detail kriteria
    public function show(Kriteria $kriterium)
    {
        return view('kriteria.show', compact('kriterium'));
    }

    // Menampilkan halaman edit kriteria
    public function edit(Kriteria $kriterium)
    {
        return view('kriteria.edit', compact('kriterium'));
    }

    // Memperbarui data kriteria
    public function update(Request $request, Kriteria $kriterium)
    {
        $data = $request->validate([
            'nama_kriteria' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
        ]);

        $kriterium->update($data);

        return redirect()
            ->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    // Menghapus data kriteria
    public function destroy(Kriteria $kriterium)
    {
        $kriterium->delete();

        return redirect()
            ->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus.');
    }
}