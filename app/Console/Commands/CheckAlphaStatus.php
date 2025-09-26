<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Karyawan;
use App\Models\Presensi;
use App\Models\izin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckAlphaStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'presensi:check-alpha';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Memeriksa karyawan yang belum absen sampai jam 14:00 dan memberikan status alpha';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::now()->format('Y-m-d');
        $now = Carbon::now();
        
        // Hanya jalankan jika waktu saat ini >= 14:00
        if ($now->format('H:i') < '14:00') {
            $this->info('Command hanya berjalan setelah jam 14:00');
            return 0;
        }
        
        $this->info('Memulai pengecekan status alpha pada tanggal ' . $today);
        
        // Ambil semua karyawan - tanpa filter status karena kolom tidak ada
        $karyawans = Karyawan::all();
        $count = 0;
        
        foreach ($karyawans as $karyawan) {
            // Cek apakah sudah ada presensi hari ini
            $presensi = Presensi::where('karyawan_id', $karyawan->id)
                ->where('tanggal', $today)
                ->first();
            
            // Cek apakah karyawan sedang izin
            $izin = izin::where('karyawan_id', $karyawan->id)
                ->where('status', 'disetujui')
                ->where('tanggal_mulai', '<=', $today)
                ->where('tanggal_selesai', '>=', $today)
                ->first();
            
            // Jika belum ada presensi dan tidak sedang izin, maka beri status alpha
            if (!$presensi && !$izin) {
                Presensi::create([
                    'karyawan_id' => $karyawan->id,
                    'tanggal' => $today,
                    'status' => 'alpha',
                    'keterangan' => 'Tidak hadir tanpa keterangan'
                ]);
                
                $count++;
                $this->info('Karyawan ' . $karyawan->nama . ' diberi status alpha');
                Log::info('Karyawan ' . $karyawan->nama . ' (ID: ' . $karyawan->id . ') diberi status alpha pada ' . $today);
            }
        }
        
        $this->info('Pengecekan selesai. ' . $count . ' karyawan diberi status alpha');
        return 0;
    }
}