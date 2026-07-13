<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // SINKRONISASI: Relasi disesuaikan dengan Model asli kamu
        $query = Jadwal::with(['kelas', 'mapel', 'guru']);

        // Filter berdasarkan role
        if ($user->role == 'guru') {
            $guru = Guru::where('user_id', $user->id)->first();
            if ($guru) {
                $query->where('guru_id', $guru->id);
            }
        } elseif ($user->role == 'siswa') {
            $siswa = Siswa::where('user_id', $user->id)->first();
            if ($siswa && $siswa->kelas_id) {
                $query->where('kelas_id', $siswa->kelas_id);
            }
        } elseif ($user->role == 'admin' && $request->has('kelas_id') && $request->kelas_id != '') {
            $query->where('kelas_id', $request->kelas_id);
        }

        // PERBAIKAN SINKRONISASI DATABASE: Mengurutkan berdasarkan jam_mulai
        $jadwalData = $query->orderBy('hari')->orderBy('jam_mulai')->get();

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $kelasList = Kelas::all();

        return view('jadwal.index', compact('hariList', 'kelasList', 'jadwalData'));
    }

    /**
     * Menampilkan form tambah jadwal (Hanya untuk Admin)
     */
    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Aksi ilegal!');
        }

        $kelasList = Kelas::all();
        $mapelList = MataPelajaran::all();
        $guruList = Guru::all();

        return view('jadwal.create', compact('kelasList', 'mapelList', 'guruList'));
    }

    /**
     * Simpan jadwal baru (hanya admin)
     */
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Aksi ilegal!');
        }

        // SINKRONISASI VALIDASI: Menggunakan nama kolom database asli kamu
        $request->validate([
            'kelas_id'          => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id'           => 'required|exists:guru,id',
            'hari'              => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai'         => 'required|date_format:H:i',
            'jam_selesai'       => 'required|date_format:H:i|after:jam_mulai',
            'ruang'             => 'nullable|string|max:255',
        ]);

        $jam_mulai = $request->jam_mulai;
        $jam_selesai = $request->jam_selesai;

        // PERBAIKAN 1: Logika cek bentrok yang lebih akurat dan aman untuk tabel kosong (anti false-positive)
        $cekBentrok = Jadwal::where('kelas_id', $request->kelas_id)
            ->where('hari', $request->hari)
            ->where(function($query) use ($jam_mulai, $jam_selesai) {
                $query->where(function($q) use ($jam_mulai, $jam_selesai) {
                    $q->where('jam_mulai', '<=', $jam_mulai)
                      ->where('jam_selesai', '>', $jam_mulai);
                })
                ->orWhere(function($q) use ($jam_mulai, $jam_selesai) {
                    $q->where('jam_mulai', '<', $jam_selesai)
                      ->where('jam_selesai', '>=', $jam_selesai);
                })
                ->orWhere(function($q) use ($jam_mulai, $jam_selesai) {
                    $q->where('jam_mulai', '>=', $jam_mulai)
                      ->where('jam_selesai', '<=', $jam_selesai);
                });
            })->exists();

        if ($cekBentrok) {
            return back()->withInput()->withErrors(['jam_mulai' => 'Kelas ini sudah terisi jadwal lain pada jam tersebut!']);
        }

        // Simpan ke database sesuai kolom MariaDB kamu
        Jadwal::create([
            'kelas_id'          => $request->kelas_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id'           => $request->guru_id,
            'hari'              => $request->hari,
            'jam_mulai'         => $request->jam_mulai,
            'jam_selesai'       => $request->jam_selesai,
            'ruang'             => $request->ruang,
        ]);

        // PERBAIKAN 2: Memperbaiki typo rute redirect (menghapus titik di awal rute)
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }
}