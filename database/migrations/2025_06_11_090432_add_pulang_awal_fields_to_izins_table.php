<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('izins', function (Blueprint $table) {
            // Cek dan tambahkan kolom latitude_pulang_awal jika belum ada
            if (!Schema::hasColumn('izins', 'latitude_pulang_awal')) {
                $table->decimal('latitude_pulang_awal', 10, 8)->nullable()->after('foto');
            }
            
            // Cek dan tambahkan kolom longitude_pulang_awal jika belum ada
            if (!Schema::hasColumn('izins', 'longitude_pulang_awal')) {
                $table->decimal('longitude_pulang_awal', 11, 8)->nullable()->after('latitude_pulang_awal');
            }
            
            // Cek dan tambahkan kolom jam_keluar_tercatat jika belum ada
            if (!Schema::hasColumn('izins', 'jam_keluar_tercatat')) {
                $table->time('jam_keluar_tercatat')->nullable()->after('longitude_pulang_awal');
            }
            
            // Cek dan tambahkan kolom approved_at jika belum ada
            if (!Schema::hasColumn('izins', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('updated_at');
            }
            
            // Cek dan tambahkan kolom rejected_at jika belum ada
            if (!Schema::hasColumn('izins', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('approved_at');
            }
        });
        
        // Update enum jenis_izin untuk menambahkan 'pulang_awal' jika belum ada
        try {
            DB::statement("ALTER TABLE izins MODIFY COLUMN jenis_izin ENUM('sakit', 'izin', 'izin setengah hari', 'pulang_awal') NOT NULL");
        } catch (\Exception $e) {
            // Jika gagal update enum, coba cek apakah 'pulang_awal' sudah ada
            echo "Info: Enum jenis_izin mungkin sudah termasuk 'pulang_awal' atau ada error: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('izins', function (Blueprint $table) {
            // Drop kolom yang ditambahkan (hanya jika ada)
            $columnsToDrop = [
                'latitude_pulang_awal',
                'longitude_pulang_awal', 
                'jam_keluar_tercatat'
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('izins', $column)) {
                    $table->dropColumn($column);
                }
            }
            
            // Note: approved_at dan rejected_at tidak di-drop karena mungkin digunakan untuk izin lainnya
        });
        
        // Revert enum jenis_izin (hapus 'pulang_awal')
        try {
            DB::statement("ALTER TABLE izins MODIFY COLUMN jenis_izin ENUM('sakit', 'izin', 'izin setengah hari') NOT NULL");
        } catch (\Exception $e) {
            echo "Info: Gagal revert enum jenis_izin: " . $e->getMessage() . "\n";
        }
    }
};