<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.com',
            'username' => 'anggi',
            'password' => ('anggi123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'test spd',
            'email' => 'guru@sekolah.com',
            'username' => 'test spd',
            'password' => ('222111'),
            'role' => 'guru',
        ]);

        User::create([
            'name' => 'anggi hartawan',
            'email' => 'siswa@sekolah.com',
            'username' => 'anggi hartawan',
            'password' => ('111222'),
            'role' => 'siswa',
        ]);
    }
}