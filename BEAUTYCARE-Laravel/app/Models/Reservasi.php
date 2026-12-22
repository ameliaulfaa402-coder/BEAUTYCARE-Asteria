<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    //
    protected $table = 'reservasi';

    protected $fillable = [
        'pelanggan_id',
        'tanggal_reservasi',
        'jam_reservasi',
        'status',
        'catatan',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detailReservasi()
    {
        return $this->hasMany(DetailReservasi::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

}
