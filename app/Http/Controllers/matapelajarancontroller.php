<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class matapelajarancontroller extends Controller
{

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    /**
     * Tampilkan daftar mata pelajaran
     */
    public function index()
    {
        $mapel = MataPelajaran::orderBy('kode_mapel')->get();
        return view('mapel.index', compact('mapel'));
    }

    /**
     * Form tambah mata pelajaran
     */
    public function create()
    {
        return view('mapel.create');
    }

    /**
     * Simpan mata pelajaran baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel'    => 'required|string|max:10|unique:mata_pelajaran,kode_mapel',
            'nama_mapel'    => 'required|string|max:100',
            'jam_per_minggu'=> 'required|integer|min:1|max:40',
        ]);

        MataPelajaran::create([
            'kode_mapel'    => strtoupper($request->kode_mapel),
            'nama_mapel'    => $request->nama_mapel,
            'jam_per_minggu'=> $request->jam_per_minggu,
        ]);

        return redirect()->route('admin.mapel.index')
                         ->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    /**
     * Form edit mata pelajaran
     */
    public function edit(MataPelajaran $mapel)
    {
        return view('mapel.edit', compact('mapel'));
    }

    /**
     * Update mata pelajaran
     */
    public function update(Request $request, MataPelajaran $mapel)
    {
        $request->validate([
            'kode_mapel'    => 'required|string|max:10|unique:mata_pelajaran,kode_mapel,' . $mapel->id,
            'nama_mapel'    => 'required|string|max:100',
            'jam_per_minggu'=> 'required|integer|min:1|max:40',
        ]);

        $mapel->update([
            'kode_mapel'    => strtoupper($request->kode_mapel),
            'nama_mapel'    => $request->nama_mapel,
            'jam_per_minggu'=> $request->jam_per_minggu,
        ]);

        return redirect()->route('admin.mapel.index')
                         ->with('success', 'Mata pelajaran berhasil diperbarui!');
    }

    /**
     * Hapus mata pelajaran
     * Cek dulu apakah masih dipakai di jadwal atau nilai
     */
    public function destroy(MataPelajaran $mapel)
    {
        // Cek apakah mapel masih dipakai di jadwal
        if ($mapel->jadwal()->count() > 0) {
            return back()->withErrors(['msg' => 'Mata pelajaran ini masih digunakan di jadwal, tidak bisa dihapus!']);
        }

        // Cek apakah mapel masih dipakai di nilai
        if ($mapel->nilai()->count() > 0) {
            return back()->withErrors(['msg' => 'Mata pelajaran ini masih memiliki data nilai, tidak bisa dihapus!']);
        }

        $mapel->delete();
        return redirect()->route('admin.mapel.index')
                         ->with('success', 'Mata pelajaran berhasil dihapus!');
    }
}
}
