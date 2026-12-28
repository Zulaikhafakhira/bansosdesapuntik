<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunMasyarakatController extends Controller
{
    public function index()
    {
        $masyarakats = User::where('role', 'masyarakat')
            ->latest()
            ->get();

        return view('akun-masyarakat.index', compact('masyarakats'));
    }

    public function create()
    {
        return view('akun-masyarakat.create');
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
            'role' => 'masyarakat',
        ]);

        return redirect()
            ->route('akun-masyarakat.index')
            ->with('success', 'Akun masyarakat berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        abort_unless($user->role === 'masyarakat', 404);

        return view('akun-masyarakat.show', compact('user'));
    }

    public function destroy(User $user)
    {
        abort_unless($user->role === 'masyarakat', 404);

        $user->delete();

        return redirect()
            ->route('akun-masyarakat.index')
            ->with('success', 'Akun masyarakat berhasil dihapus.');
    }
}