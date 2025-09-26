<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Carbon\Carbon;
use App\Models\Karyawan;
use App\Models\Presensi;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\CheckAlphaStatus::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Jalankan pengecekan alpha setiap hari pada jam 14:00
        $schedule->command('presensi:check-alpha')->dailyAt('14:00');
        
        // Tandai hari Minggu sebagai libur secara otomatis (dijalankan setiap hari pada jam 00:05)
        $schedule->call(function () {
            $today = Carbon::now()->format('Y-m-d');
            $isSunday = Carbon::now()->isDayOfWeek(Carbon::SUNDAY);
            
            // Hanya jalankan jika hari ini adalah hari Minggu
            if ($isSunday) {
                // Ambil semua karyawan
                $karyawans = Karyawan::all();
                
                foreach ($karyawans as $karyawan) {
                    // Cek apakah sudah ada presensi untuk karyawan ini pada hari ini
                    $existingPresensi = Presensi::where('karyawan_id', $karyawan->id)
                                               ->where('tanggal', $today)
                                               ->first();
                    
                    if (!$existingPresensi) {
                        // Jika belum ada, buat entri baru dengan status libur
                        Presensi::create([
                            'karyawan_id' => $karyawan->id,
                            'tanggal' => $today,
                            'status' => Presensi::STATUS_LIBUR,
                            'keterangan' => 'Hari Minggu (Libur)'
                        ]);
                    } else if ($existingPresensi->status !== Presensi::STATUS_LIBUR) {
                        // Jika sudah ada tapi bukan status libur, perbarui ke status libur
                        $existingPresensi->update([
                            'status' => Presensi::STATUS_LIBUR,
                            'keterangan' => 'Hari Minggu (Libur)'
                        ]);
                    }
                }
            }
        })->dailyAt('00:05'); // Dijalankan setiap hari tepat jam 00:05 pagi
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}