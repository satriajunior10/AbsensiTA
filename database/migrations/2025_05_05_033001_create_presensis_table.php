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
        Schema::create('presensis', function (Blueprint $table) {
            $table->id();
            // Relasi dengan tabel karyawan
            $table->foreignId('karyawan_id')->constrained()->onDelete('cascade');
            
            // Kolom tanggal, jam masuk, jam keluar, status presensi, dan lokasi
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            
            // Mengganti enum dengan string untuk status
            $table->string('status')->default('hadir'); // Status presensi dengan default 'hadir'
            
            // Kolom untuk lokasi dan keterangan
            $table->string('latitude_masuk')->nullable();
            $table->string('longitude_masuk')->nullable();
            $table->string('latitude_keluar')->nullable();
            $table->string('longitude_keluar')->nullable();
            $table->text('keterangan')->nullable();
            
            // Kolom foto untuk presensi masuk dan keluar
            $table->string('foto_masuk')->nullable();
            $table->string('foto_keluar')->nullable();
            
            // Kolom timestamps (created_at, updated_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensis');
    }
};
