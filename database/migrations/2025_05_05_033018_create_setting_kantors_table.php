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
        Schema::create('setting_kantors', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kantor')->default('RedCard Batam');
            $table->string('alamat_kantor');
            $table->string('latitude');
            $table->string('longitude');
            $table->integer('radius_absensi')->default(100); // dalam meter
            $table->time('jam_masuk')->default('08:00:00');
            $table->time('jam_keluar')->default('17:00:00');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting_kantors');
    }
};
