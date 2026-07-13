<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'siswa')->first();
        $kelas = Kelas::where('nama_kelas', 'X IPA 1')->first();
        if ($user && $kelas) {
            Siswa::create([
                'user_id' => $user->id,
                'nis' => '12345',
                'nama' => 'Anggi Hartawan',
                'kelas_id' => $kelas->id,
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2007-05-10',
                'alamat' => 'Jl. Mawar No. 5',
                'no_hp' => '08567890123',
                'status' => 'aktif',
            ]);
            
        }
    }
}