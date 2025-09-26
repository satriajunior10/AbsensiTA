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
        Schema::table('cutis', function (Blueprint $table) {
            $table->decimal('latitude_pulang_awal', 10, 8)->nullable()->after('approved_by');
            $table->decimal('longitude_pulang_awal', 11, 8)->nullable()->after('latitude_pulang_awal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cutis', function (Blueprint $table) {
            $table->dropColumn(['latitude_pulang_awal', 'longitude_pulang_awal']);
        });
    }
};