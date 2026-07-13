<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Guru;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'guru')->first();
        if ($user) {
            Guru::create([
                'user_id' => $user->id,
                'nidn' => '1234567890',
                'nama' => 'Budi Santoso',
                'mata_pelajaran_utama' => 'Matematika',
                'no_hp' => '08123456789',
                'alamat' => 'Jl. Merdeka No. 1',
            ]);
        }
    }
}