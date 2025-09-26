<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Izin;  // CHANGED: Dari Cuti ke Izin
use App\Models\Karyawan;
use App\Models\Notification;
use App\Models\Presensi;
use App\Models\SettingKantor;
use Carbon\Carbon;
use App\Http\Controllers\Pimpinan\NotificationController as PimpinanNotificationController;

class PulangawalController extends Controller
{
    /**
     * Calculate distance between two coordinates
     * 
     * @param float $lat1 First latitude
     * @param float $lon1 First longitude
     * @param float $lat2 Second latitude
     * @param float $lon2 Second longitude
     * @return float Distance in meters
     */
    protected function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + 
                cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        
        // Convert miles to meters
        return $miles * 1609.344;
    }

    // Menampilkan form pengajuan pulang awal
    public function create()
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        
        // Ambil notifikasi untuk user
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return view('karyawan.presensi.pulangawal', compact('karyawan', 'notifications', 'unreadCount'));
    }

    // Menyimpan pengajuan pulang awal
    public function store(Request $request)
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();

        // Validasi input
        $request->validate([
            'alasan_pulang' => 'required|string|max:500',
            'lokasi' => 'required|string', // GPS coordinate required
        ], [
            'alasan_pulang.required' => 'Alasan pulang awal harus diisi.',
            'alasan_pulang.max' => 'Alasan pulang awal maksimal 500 karakter.',
            'lokasi.required' => 'Lokasi GPS harus tersedia untuk mengajukan pulang awal.',
        ]);

        $today = Carbon::today()->format('Y-m-d');
        $currentTime = Carbon::now()->format('H:i:s');

        // Parse GPS coordinates
        $koordinat = explode(',', $request->lokasi);
        if (count($koordinat) !== 2) {
            return redirect()->back()->with('error', 'Format koordinat GPS tidak valid.');
        }
        
        $latitude = floatval(trim($koordinat[0]));
        $longitude = floatval(trim($koordinat[1]));

        // Validate GPS coordinates
        if ($latitude == 0 || $longitude == 0) {
            return redirect()->back()->with('error', 'Koordinat GPS tidak valid. Pastikan GPS aktif.');
        }

        // UPDATED: Cek apakah sudah ada pengajuan pulang awal untuk hari ini menggunakan table izins
        $existingRequest = Izin::where('karyawan_id', $karyawan->id)
            ->where('jenis_izin', 'pulang_awal')
            ->where('tanggal_mulai', $today)
            ->first();

        if ($existingRequest) {
            return redirect()->back()->with('error', 'Anda sudah mengajukan pulang awal untuk hari ini.');
        }

        // Cek apakah sudah absen masuk hari ini
        $presensi = Presensi::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();

        if (!$presensi || !$presensi->jam_masuk) {
            return redirect()->back()->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }

        // Cek apakah sudah absen keluar hari ini
        if ($presensi->jam_keluar) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absen keluar hari ini.');
        }

        // Validasi radius kantor untuk pengajuan pulang awal
        $settingKantor = SettingKantor::first();
        if ($settingKantor) {
            $jarak = $this->hitungJarak(
                $latitude, 
                $longitude, 
                $settingKantor->latitude, 
                $settingKantor->longitude
            );

            // Allow slightly larger radius for pulang awal request (1.5x normal radius)
            $maxRadius = $settingKantor->radius_absensi * 1.5;
            
            if ($jarak > $maxRadius) {
                return redirect()->back()->with('error', 
                    'Anda berada di luar radius kantor untuk mengajukan pulang awal! Jarak Anda: ' . 
                    round($jarak) . ' meter (maksimal: ' . round($maxRadius) . ' meter)');
            }
        }

        try {
            // STEP 1: Catat jam keluar di presensi
            $presensi->update([
                'jam_keluar' => $currentTime,
                'latitude_keluar' => $latitude,
                'longitude_keluar' => $longitude,
                'keterangan' => "Pulang awal melalui pengajuan (keluar jam {$currentTime})"
            ]);

            Log::info("Jam keluar otomatis dicatat untuk karyawan {$karyawan->id} pada {$today} jam {$currentTime} melalui pengajuan pulang awal");

            // STEP 2: UPDATED - Simpan pengajuan pulang awal ke table izins
            $izin = Izin::create([
                'karyawan_id' => $karyawan->id,
                'jenis_izin' => 'pulang_awal',                    // CHANGED: Dari jenis_cuti ke jenis_izin
                'tanggal_mulai' => $today,
                'tanggal_selesai' => $today,
                'jumlah_hari' => 1,
                'alasan_izin' => $request->alasan_pulang,        // CHANGED: Dari alasan_cuti ke alasan_izin
                'status' => 'pending',
                'latitude_pulang_awal' => $latitude,             // Custom field untuk GPS pulang awal
                'longitude_pulang_awal' => $longitude,           // Custom field untuk GPS pulang awal
                'jam_keluar_tercatat' => $currentTime,          // ADDED: Simpan jam keluar yang sudah dicatat
                'foto' => null,                                  // ADDED: Pulang awal tidak perlu foto
                'original_filename' => null,                     // ADDED: Pulang awal tidak perlu file
            ]);
            
            // Buat notifikasi untuk karyawan
            Notification::create([
                'user_id' => $user->id, 
                'title' => 'Pengajuan Pulang Awal Terkirim',
                'message' => "Pengajuan pulang awal Anda untuk hari ini telah terkirim dan jam keluar ({$currentTime}) telah dicatat. Menunggu persetujuan pimpinan.",
                'type' => 'info',
                'link' => route('pulangawal.status'),
                'is_read' => false,
            ]);
            
            // Buat notifikasi untuk semua pimpinan
            $namaPengaju = $karyawan->nama_lengkap ?? $user->name;
            PimpinanNotificationController::notifyPimpinan(
                'Pengajuan Pulang Awal Baru',
                'Pengajuan pulang awal dari ' . $namaPengaju . ' untuk hari ini memerlukan persetujuan Anda. Jam keluar telah dicatat pada ' . $currentTime,
                'pending',
                route('pimpinan.pengajuan')
            );

            return redirect()->route('karyawan.dashboard')->with('success', "Pengajuan pulang awal berhasil dikirim dan jam keluar ({$currentTime}) telah dicatat!");

        } catch (\Exception $e) {
            Log::error('Error saat menyimpan pengajuan pulang awal: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan pengajuan pulang awal.');
        }
    } 

    // Menampilkan daftar pengajuan pulang awal (untuk user)
    public function status()
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();

        // UPDATED: Menggunakan table izins dengan jenis_izin = 'pulang_awal'
        $pengajuanPulangAwal = Izin::where('karyawan_id', $karyawan->id)
            ->where('jenis_izin', 'pulang_awal')
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Ambil notifikasi untuk user
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return view('karyawan.presensi.pulangawal-status', compact('karyawan', 'pengajuanPulangAwal', 'notifications', 'unreadCount'));
    }

    // UPDATED: Menyetujui pulang awal menggunakan model Izin
    public function approve(Izin $izin)
    {
        $user = Auth::user();

        // Hanya pimpinan yang bisa menyetujui
        if ($user->role != 'pimpinan') {
            return redirect()->back()->with('error', 'Hanya pimpinan yang bisa menyetujui pulang awal.');
        }

        // UPDATED: Pastikan izin yang diakses adalah tipe pulang_awal
        if ($izin->jenis_izin != 'pulang_awal') {
            return redirect()->back()->with('error', 'Pengajuan tidak ditemukan.');
        }

        // Update status pulang awal menjadi approved
        $izin->update([
            'status' => 'Disetujui',                           // UPDATED: Konsisten dengan status di IzinController
            'approved_by' => $user->id,
            'approved_at' => Carbon::now(),                    // ADDED: Timestamp persetujuan
        ]);
        
        // Buat notifikasi untuk karyawan
        $karyawan = $izin->karyawan;
        $tanggal = Carbon::parse($izin->tanggal_mulai);
        
        Notification::create([
            'user_id' => $karyawan->user_id,
            'title' => 'Pengajuan Pulang Awal Disetujui',
            'message' => 'Pengajuan pulang awal Anda untuk tanggal ' . $tanggal->format('d-m-Y') . ' telah disetujui.',
            'type' => 'success',
            'link' => route('pulangawal.status'),
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Pengajuan pulang awal berhasil disetujui!');
    }

    // UPDATED: Menolak pulang awal menggunakan model Izin
    public function reject(Izin $izin)
    {
        $user = Auth::user();

        // Hanya pimpinan yang bisa menolak
        if ($user->role != 'pimpinan') {
            return redirect()->back()->with('error', 'Hanya pimpinan yang bisa menolak pulang awal.');
        }

        // UPDATED: Pastikan izin yang diakses adalah tipe pulang_awal
        if ($izin->jenis_izin != 'pulang_awal') {
            return redirect()->back()->with('error', 'Pengajuan tidak ditemukan.');
        }

        // Jika pengajuan ditolak, hapus jam keluar yang sudah dicatat
        $today = Carbon::parse($izin->tanggal_mulai)->format('Y-m-d');
        $presensi = Presensi::where('karyawan_id', $izin->karyawan_id)
            ->where('tanggal', $today)
            ->first();

        if ($presensi && strpos($presensi->keterangan, 'Pulang awal melalui pengajuan') !== false) {
            $presensi->update([
                'jam_keluar' => null,
                'latitude_keluar' => null,
                'longitude_keluar' => null,
                'keterangan' => null
            ]);
            
            Log::info("Jam keluar dan koordinat dibatalkan untuk karyawan {$izin->karyawan_id} pada {$today} karena pengajuan pulang awal ditolak");
        }

        // Update status pulang awal menjadi rejected
        $izin->update([
            'status' => 'Ditolak',                            // UPDATED: Konsisten dengan status di IzinController
            'approved_by' => $user->id,
            'rejected_at' => Carbon::now(),                   // ADDED: Timestamp penolakan
        ]);
        
        // Buat notifikasi untuk karyawan
        $karyawan = $izin->karyawan;
        $tanggal = Carbon::parse($izin->tanggal_mulai);
        
        Notification::create([
            'user_id' => $karyawan->user_id,
            'title' => 'Pengajuan Pulang Awal Ditolak',
            'message' => 'Pengajuan pulang awal Anda untuk tanggal ' . $tanggal->format('d-m-Y') . ' telah ditolak. Jam keluar telah dibatalkan.',
            'type' => 'error',
            'link' => route('pulangawal.status'),
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Pengajuan pulang awal berhasil ditolak dan jam keluar telah dibatalkan.');
    }
}