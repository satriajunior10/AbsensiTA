<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Karyawan;
use App\Models\Presensi;
use App\Models\izin;
use Carbon\Carbon;

class AlphaCheckerController extends Controller
{
    /**
     * Endpoint untuk mengecek dan memperbarui status alpha
     * Dapat dipanggil melalui CRON atau webhook eksternal
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkAlphaStatus(Request $request)
    {
        // Validasi token untuk keamanan (Opsional)
        $token = $request->header('X-Alpha-Token');
        $validToken = env('ALPHA_CHECK_TOKEN', 'secret-token-for-alpha-checker');
        
        if ($token !== $validToken) {
            Log::warning('Upaya akses token alpha checker tidak valid');
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $today = Carbon::now()->format('Y-m-d');
        $now = Carbon::now();
        
        // Hanya jalankan jika waktu saat ini >= 14:00
        if ($now->format('H:i') < '14:00') {
            Log::info('Alpha checker dijalankan sebelum jam 14:00, tidak ada tindakan yang diambil');
            return response()->json(['message' => 'Terlalu dini untuk memeriksa status alpha'], 200);
        }
        
        Log::info('Memulai pengecekan status alpha pada tanggal ' . $today);
        
        // Ambil semua karyawan - tanpa filter status
        $karyawans = Karyawan::all();
        $count = 0;
        $updatedKaryawans = [];
        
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
                $updatedKaryawans[] = [
                    'id' => $karyawan->id,
                    'nama' => $karyawan->nama,
                    'status' => 'alpha'
                ];
                
                Log::info('Karyawan ' . $karyawan->nama . ' (ID: ' . $karyawan->id . ') diberi status alpha pada ' . $today);
            }
        }
        
        Log::info('Pengecekan status alpha selesai. ' . $count . ' karyawan diberi status alpha');
        
        return response()->json([
            'message' => 'Pengecekan status alpha selesai',
            'date' => $today,
            'total_alpha' => $count,
            'updated_karyawans' => $updatedKaryawans
        ]);
    }
}