<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    // SINKRONISASI: Daftarkan semua field sesuai input controller & kolom database asli
    protected $fillable = [
        'kelas_id',
        'mata_pelajaran_id', // Gunakan ini jika di database namanya mata_pelajaran_id
        'guru_id',
        'hari',
        'jam_mulai',         // Wajib ada agar jam_mulai bisa disimpan!
        'jam_selesai',       // Wajib ada agar jam_selesai bisa disimpan!
        'ruang',             // Wajib ada agar ruang bisa disimpan!
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function mapel()
    {
        // Tetap gunakan method nama mapel(), tapi foreign key-nya arahkan ke mata_pelajaran_id
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}