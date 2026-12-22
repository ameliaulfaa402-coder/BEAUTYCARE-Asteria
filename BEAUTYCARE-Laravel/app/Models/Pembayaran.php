<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    //
    protected $table = 'pembayaran';

    protected $fillable = [
        'reservasi_id',
        'total_pembayaran',
        'metode_pembayaran',
        'status_pembayaran',
        'tanggal_pembayaran',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }
    
}
