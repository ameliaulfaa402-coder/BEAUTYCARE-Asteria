<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    //
    protected $table = 'pegawai';

    protected $fillable = [
        'nama_pegawai',
        'no_telepon',
        'alamat',
        'jabatan',
    ];

    public function jadwal()
    {
        return $this->hasMany(JadwalPegawai::class);
    }

    public function detailReservasi()
    {
        return $this->hasMany(DetailReservasi::class);
    }
    
}
