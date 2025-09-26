<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKaryawansTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('karyawans', function (Blueprint $table) {
            $table->id(); // ID untuk tabel karyawan
            // Relasi dengan tabel users
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Kolom NIK (Nomor Induk Karyawan)
            $table->string('nik')->unique();
            
            // Kolom nama, alamat, no_hp, tanggal masuk
            $table->string('nama');
            $table->string('alamat');
            $table->string('no_hp');
            $table->date('tanggal_masuk');
            
            // Relasi dengan tabel jabatan
            $table->foreignId('jabatan_id')->constrained()->onDelete('cascade');
            
            // Kolom timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
}
