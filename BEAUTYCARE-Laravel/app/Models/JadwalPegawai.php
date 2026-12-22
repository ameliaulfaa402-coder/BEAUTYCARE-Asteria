<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPegawai extends Model
{
    //
    protected $table = 'jadwal_pegawai';

    protected $fillable = [
        'pegawai_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
    
}
