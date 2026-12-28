<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunPetugasController extends Controller
{
    public function index()
    {
        $petugas = User::where('role', 'petugas')
            ->latest()
            ->get();

        return view('akun-petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('akun-petugas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'petugas',
        ]);

        return redirect()
            ->route('akun-petugas.index')
            ->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        abort_unless($user->role === 'petugas', 404);

        return view('akun-petugas.show', compact('user'));
    }

    public function destroy(User $user)
    {
        abort_unless($user->role === 'petugas', 404);

        $user->delete();

        return redirect()
            ->route('akun-petugas.index')
            ->with('success', 'Akun petugas berhasil dihapus.');
    }
}