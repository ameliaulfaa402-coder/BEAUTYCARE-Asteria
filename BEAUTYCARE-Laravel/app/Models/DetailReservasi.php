<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailReservasi extends Model
{
    //
    protected $table = 'detail_reservasi';

    protected $fillable = [
        'reservasi_id',
        'layanan_id',
        'pegawai_id',
        'harga',
        'jam_mulai',
        'jam_selesai',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
    
}
