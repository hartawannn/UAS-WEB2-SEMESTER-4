<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $fillable = [
        'siswa_id', 'mata_pelajaran_id', 'guru_id', 'kelas_id', 'semester', 'tahun_ajaran',
        'nilai_tugas', 'nilai_uts', 'nilai_uas', 'nilai_akhir', 'predikat'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class,'siswa_id');
    }

     public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class,'mata_pelajaran_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class,'guru_id');
    }

     public function kelas()
    {
        return $this->belongsTo(Kelas::class,'kelas_id');
    }

}
