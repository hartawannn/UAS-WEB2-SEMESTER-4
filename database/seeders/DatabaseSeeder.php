<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KelasSeeder::class,
            MataPelajaranSeeder::class,
            UserSeeder::class,
            GuruSeeder::class,
            SiswaSeeder::class,
        ]);
    }
}