<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class matapelajaran extends Model
{
    protected $table = 'mata_pelajaran';
    protected $fillable = ['kode_mapel', 'nama_mapel', 'jam_per_minggu'];

     public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }

     public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }



}
