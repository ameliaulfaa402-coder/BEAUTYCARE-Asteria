<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_reservasi', function (Blueprint $table) {
           $table->id();

            $table->foreignId('reservasi_id')
                  ->constrained('reservasi')
                  ->onDelete('cascade');

            $table->foreignId('layanan_id')
                  ->constrained('layanan')
                  ->onDelete('restrict');

            $table->foreignId('pegawai_id')
                  ->constrained('pegawai')
                  ->onDelete('restrict');

            $table->decimal('harga', 12, 2);
            $table->time('jam_mulai');
            $table->time('jam_selesai');

            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_reservasis');
    }
};
