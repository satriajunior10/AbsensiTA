<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJabatanIdToKaryawansTable extends Migration
{
    public function up()
    {
        Schema::table('karyawans', function (Blueprint $table) {
            // Cek apakah kolom 'jabatan_id' sudah ada
            if (!Schema::hasColumn('karyawans', 'jabatan_id')) {
                $table->foreignId('jabatan_id')->constrained('jabatans')->onDelete('cascade');
            }
        });
    }

    public function down()
    {
        Schema::table('karyawans', function (Blueprint $table) {
            $table->dropForeign(['jabatan_id']);
            $table->dropColumn('jabatan_id');
        });
    }
}
