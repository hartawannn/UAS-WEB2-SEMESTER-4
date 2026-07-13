<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class authcontroller extends Controller
{
     public function showLogin()
    {
        return view('auth.login');
    }

    
public function login(Request $request)
    {
        // 1. Validasi input form terlebih dahulu
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Buat array credentials baru dengan nama variabel yang bersih
        $loginData = [
            'username'     => $request->username, // Mencocokkan input form ke kolom 'name' di database
            'password' => $request->password  // Mencocokkan input form ke kolom 'password' di database
        ];

        // 3. Proses pengecekan login menggunakan array $loginData
        if (Auth::attempt($loginData)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // 4. Jika gagal, kembalikan ke halaman login dengan pesan eror
        return back()->withErrors([
            'username' => 'Nama Siswa atau Password (NISN) yang kamu masukkan tidak cocok.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
