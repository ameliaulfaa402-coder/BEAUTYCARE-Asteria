<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    //
    protected $table = 'pelanggan';

    protected $fillable = [
        'nama_pelanggan',
        'no_telepon',
        'alamat',
    ];

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }
    
}
