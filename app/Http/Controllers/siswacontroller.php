<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
class siswacontroller extends Controller
{
    public function index(Request $request)
    {
       // Mengambil keyword dari input pencarian Bootstrap (name="search")
        $search = $request->get('search');

        if ($search) {
            // Mencari berdasarkan nama atau nis sesuai field database kamu
            $dataSiswa = Siswa::where('nama', 'LIKE', "%$search%")
                              ->orWhere('nis', 'LIKE', "%$search%")
                              ->paginate(10);
        } else {
            $dataSiswa = Siswa::with(['user', 'kelas'])->paginate(10);
        }

        return view('siswa.index', compact('dataSiswa'));
    }

    /**
     * 2. FORM TAMBAH SISWA
     */
    public function create()
    {
        // Jika kamu punya tabel kelas, bisa dioper ke sini untuk dropdown select di Bootstrap
        // $kelas = \App\Models\Kelas::all();
        // return view('siswa.create', compact('kelas'));
        $kelas = Kelas::all();
        return view('siswa.create', compact('kelas'));
    }

    /**
     * 3. SIMPAN DATA SISWA BARU
     */
    public function store(Request $request)
    {
        // Validasi ketat berdasarkan aturan Null & Type di database kamu
        $request->validate([
            'username'      => 'required|string|unique:users,username|max:255',
            'email'         => 'required|email|unique:users,email|max:255',
            'password'      => 'required|string|min:6',
            'nis'           => 'required|string|unique:siswa,nis', 
            'nama'          => 'required|string|max:255',
            'kelas_id'      => 'nullable|numeric', 
            'jenis_kelamin' => 'required|in:L,P',  
            'tempat_lahir'  => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat'        => 'nullable|string',
            'no_hp'         => 'nullable|string|max:15',
            'status'        => 'required|in:aktif,lulus,pindahan,dropout',
        ]);

        // Proses insert data ke database
        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'username' => $request->username,
            'password' => $request->password, 
            'role'     => 'siswa', // Default langsung role siswa
        ]);
        Siswa::create([
        'user_id'       => $user->id, // <--- ID user yang baru dibuat langsung diikat ke sini otomatis!
        'nis'           => $request->nis,
        'nama'          => $request->nama,
        'kelas_id'      => $request->kelas_id,
        'jenis_kelamin' => $request->jenis_kelamin,
        'tempat_lahir'  => $request->tempat_lahir,
        'tanggal_lahir' => $request->tanggal_lahir,
        'alamat'        => $where = $request->alamat,
        'no_hp'         => $request->no_hp,
        'status'        => $request->status, 
    ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil disimpan!');
    }

    /**
     * 4. FORM EDIT SISWA
     */
    public function edit($id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);
        $kelas = Kelas::all();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    /**
     * 5. UPDATE DATA SISWA
     */
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = User::findOrFail($siswa->user_id);

        $request->validate([
            // user_id tidak perlu diisi ulang saat edit; biarkan nullable dan pertahankan nilai lama
            'user_id'       => 'nullable|numeric',
            'nis'           => 'required|string|unique:siswa,nis,' . $id, // Bypass unique untuk id sendiri
            'nama'          => 'required|string|max:255',
            'kelas_id'      => 'nullable|numeric',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat'        => 'nullable|string',
            'no_hp'         => 'nullable|string|max:15',
            'status'        => 'required|in:aktif,lulus,pindahan,dropout',
        ]);

        $userData = [
            'name'     => $request->nama,
            'email'    => $request->email,
            'username' => $request->username,
        ];
        // Kalau password diisi di form, baru ikut di-update
        if ($request->password) {
            $userData['password'] = $request->password;
        }
        $user->update($userData);

        $siswa->update([
            'user_id'       => $request->user_id ?? $siswa->user_id,
            'nis'           => $request->nis,
            'nama'          => $request->nama,
            'kelas_id'      => $request->kelas_id,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir'  => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
            'no_hp'         => $request->no_hp,
            'status'        => $request->status,
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * 6. HAPUS DATA SISWA
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        User::where('id', $siswa->user_id)->delete();
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil didelete!');
    } 
    
}
