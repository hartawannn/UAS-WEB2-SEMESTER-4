<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $fillable = ['user_id', 'nidn', 'nama', 'mata_pelajaran_utama', 'no_hp', 'alamat'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

     public function kelasWali()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

     public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

}
