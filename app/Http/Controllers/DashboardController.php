<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $jadwalData = collect();

        if ($user->role == 'admin') {
            $jadwalData = Jadwal::with(['kelas', 'mapel', 'guru'])
                                ->orderBy('hari')
                                ->orderBy('jam_mulai')
                                ->get();
            return view('dashboard.admin', compact('jadwalData'));
        } elseif ($user->role == 'guru') {
            $guru = Guru::where('user_id', $user->id)->first();
            if ($guru) {
                $jadwalData = Jadwal::with(['kelas', 'mapel', 'guru'])
                                    ->where('guru_id', $guru->id)
                                    ->orderBy('hari')
                                    ->orderBy('jam_mulai')
                                    ->get();
            }
            return view('dashboard.guru', compact('jadwalData'));
        } elseif ($user->role == 'siswa') {
            $siswa = Siswa::where('user_id', $user->id)->first();
            if ($siswa && $siswa->kelas_id) {
                $jadwalData = Jadwal::with(['kelas', 'mapel', 'guru'])
                                    ->where('kelas_id', $siswa->kelas_id)
                                    ->orderBy('hari')
                                    ->orderBy('jam_mulai')
                                    ->get();
            }
            return view('dashboard.siswa', compact('jadwalData'));
        }

        return abort(403);
    }
}
