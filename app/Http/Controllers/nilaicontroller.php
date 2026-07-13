<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai; 
use App\Models\Siswa;
use App\Models\Kelas; 
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        // 1. CEK JIKA YANG LOGIN ADALAH SISWA
        if (Auth::user()->role == 'siswa') {
            
            $siswa = Siswa::where('user_id', Auth::id())->first();

            if (!$siswa) {
                return redirect()->back()->with('error', 'Profil data siswa kamu belum terdaftar di sistem.');
            }

            $dataNilai = Nilai::where('siswa_id', $siswa->id)->get();

            return view('siswa.nilai', compact('siswa', 'dataNilai'));
        }

        // ========================================================
        // 2. JIKA YANG LOGIN ADALAH ADMIN / GURU
        // ========================================================
        $search = $request->get('search');
        
        if ($search) {
            // Melakukan join ke tabel mata_pelajaran agar Admin bisa mencari berdasarkan NAMA mapel
            $dataNilai = Nilai::select('nilai.*')
                ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
                ->where('mata_pelajaran.nama_mapel', 'LIKE', "%$search%")
                ->paginate(10);
        } else {
            $dataNilai = Nilai::paginate(10);
        }

        return view('admin.nilai.index', compact('dataNilai'));
    }

    // ========================================================
    // 3. MENAMPILKAN FORM INPUT NILAI (GET /nilai/create)
    // ========================================================
    public function create()
    {
        $siswaList = Siswa::where('status', 'aktif')->get();
        $kelasList = Kelas::all();
        
        // Mengambil semua data mata pelajaran dari database
        $mapelList = \Illuminate\Support\Facades\DB::table('mata_pelajaran')->get();

        return view('nilai.create', compact('siswaList', 'kelasList', 'mapelList'));
    }

    // ========================================================
    // 4. MENYIMPAN DATA NILAI KE DATABASE (POST /nilai)
    // ========================================================
    public function store(Request $request)
    {
        // Validasi menangkap input dari form
        $request->validate([
            'siswa_id'          => 'required|exists:siswa,id',
            'kelas_id'          => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id', 
            'nilai_tugas'       => 'required|numeric|min:0|max:100',
            'nilai_uts'         => 'required|numeric|min:0|max:100',
            'nilai_uas'         => 'required|numeric|min:0|max:100',
        ]);

        // 1. Cari data guru berdasarkan user_id yang sedang login (akun anggi)
        $guru = \App\Models\Guru::where('user_id', Auth::id())->first();

        // Menggunakan ID Guru hasil pencarian tinker sebelumnya (ID: 5) sebagai cadangan jika tidak ketemu
        $guruId = $guru ? $guru->id : 5; 

        // 2. Hitung Nilai Akhir (Rata-rata Tugas, UTS, UAS)
        $nilaiAkhir = ($request->nilai_tugas + $request->nilai_uts + $request->nilai_uas) / 3;

        // 3. Logika Penentuan Predikat Nilai Berdasarkan Nilai Akhir
        if ($nilaiAkhir >= 85) {
            $predikat = 'A';
        } elseif ($nilaiAkhir >= 75) {
            $predikat = 'B';
        } elseif ($nilaiAkhir >= 60) {
            $predikat = 'C';
        } else {
            $predikat = 'D';
        }

        // 4. Masukkan semua data ke tabel nilai sesuai properti $fillable
        Nilai::create([
            'siswa_id'          => $request->siswa_id,
            'kelas_id'          => $request->kelas_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id'           => $guruId, 
            'semester'          => $request->semester ?? 1, 
            
            // UBAH DARI '2025/2026' MENJADI ANGKA MURNI (Misal: 2025)
            'tahun_ajaran'      => $request->tahun_ajaran ?? 2025, 
            
            'nilai_tugas'       => $request->nilai_tugas,
            'nilai_uts'         => $request->nilai_uts,
            'nilai_uas'         => $request->nilai_uas,
            'nilai_akhir'       => round($nilaiAkhir, 2), 
            'predikat'          => $predikat,
        ]);

        return redirect()->route('dashboard')->with('success', 'Nilai siswa berhasil disimpan.');
    }
}