<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mata_pelajaran')->insert([
            ['kode_mapel' => 'MTK', 'nama_mapel' => 'Matematika', 'jam_per_minggu' => 4],
            ['kode_mapel' => 'BIND', 'nama_mapel' => 'Bahasa Indonesia', 'jam_per_minggu' => 4],
            ['kode_mapel' => 'BING', 'nama_mapel' => 'Bahasa Inggris', 'jam_per_minggu' => 4],
            ['kode_mapel' => 'FIS', 'nama_mapel' => 'Fisika', 'jam_per_minggu' => 3],
            ['kode_mapel' => 'KIM', 'nama_mapel' => 'Kimia', 'jam_per_minggu' => 3],
            ['kode_mapel' => 'BIO', 'nama_mapel' => 'Biologi', 'jam_per_minggu' => 3],
            ['kode_mapel' => 'SEJ', 'nama_mapel' => 'Sejarah', 'jam_per_minggu' => 2],
        ]);
    }
}