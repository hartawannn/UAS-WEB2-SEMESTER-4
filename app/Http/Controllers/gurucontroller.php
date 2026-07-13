<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::with('user')->get();
        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nidn' => 'required|unique:guru,nidn',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'mata_pelajaran_utama' => 'nullable|string',
            'no_hp' => 'nullable|string',
            'alamat' => 'nullable|string',
        ]);

        try {
            // Buat user account
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => 'guru',
            ]);

            // Buat data guru
            Guru::create([
                'user_id' => $user->id,
                'nidn' => $request->nidn,
                'nama' => $request->nama,
                'mata_pelajaran_utama' => $request->mata_pelajaran_utama,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]);

            return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil ditambahkan');
            
        } catch (\Exception $e) {
            // Menangkap dan menampilkan error jika transaksi ke database gagal
            dd($e->getMessage());
        }
    }

    public function show(Guru $guru)
    {
        return view('guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nidn' => 'required|unique:guru,nidn,' . $guru->id,
            'mata_pelajaran_utama' => 'nullable|string',
            'no_hp' => 'nullable|string',
            'alamat' => 'nullable|string',
        ]);

        $guru->update([
            'nama' => $request->nama,
            'nidn' => $request->nidn,
            'mata_pelajaran_utama' => $request->mata_pelajaran_utama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        // Update user name
        $guru->user->update(['name' => $request->nama]);

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil diperbarui');
    }

    public function destroy(Guru $guru)
    {
        $user = $guru->user;
        $guru->delete();
        $user->delete();

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil dihapus');
    }
}