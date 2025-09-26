<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Presensi;
use App\Models\SettingKantor;
use App\Models\Karyawan;
use App\Models\User;
use App\Models\Cuti;
use App\Models\Izin; // Tambahkan import untuk model Izin
use App\Models\HariLibur;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    /**
     * Memeriksa apakah karyawan dapat melakukan absensi hari ini
     * UPDATED: Tambahkan pengecekan izin setengah hari
     * 
     * @param  int  $karyawanId
     * @param  string  $tanggal
     * @return array
     */
    private function checkAbsensiAvailability($karyawanId, $tanggal)
    {
        // Check if the date is Sunday
        $isSunday = Carbon::parse($tanggal)->isDayOfWeek(Carbon::SUNDAY);
        if ($isSunday) {
            return [
                'available' => false,
                'message' => 'Hari ini adalah hari Minggu (libur).'
            ];
        }
        
        // Check if the date is a national holiday
        $hariLibur = HariLibur::where('tanggal', $tanggal)->first();
        if ($hariLibur) {
            return [
                'available' => false,
                'message' => 'Hari ini adalah hari libur nasional: ' . $hariLibur->keterangan
            ];
        }
        
        // Cek apakah karyawan sedang cuti yang disetujui (bukan izin setengah hari)
        /* $cuti = Cuti::where('karyawan_id', $karyawanId)
            ->where('status', 'disetujui')
            ->where('tanggal_mulai', '<=', $tanggal)
            ->where('tanggal_selesai', '>=', $tanggal)
            ->first();
        
        if ($cuti) {
            $tglMulai = Carbon::parse($cuti->tanggal_mulai)->format('d-m-Y');
            $tglSelesai = Carbon::parse($cuti->tanggal_selesai)->format('d-m-Y');
            
            return [
                'available' => false,
                'message' => "Anda tidak dapat melakukan absensi karena sedang dalam masa cuti dari {$tglMulai} sampai {$tglSelesai}."
            ];
        } */
        
        // Cek apakah karyawan sedang izin full day (sakit/izin) yang disetujui
        $izinFullDay = Izin::where('karyawan_id', $karyawanId)
            ->where('status', 'Disetujui')
            ->where('tanggal_mulai', '<=', $tanggal)
            ->where('tanggal_selesai', '>=', $tanggal)
            ->whereIn('jenis_izin', ['sakit', 'izin']) // Tidak termasuk izin setengah hari
            ->first();
        
        if ($izinFullDay) {
            $tglMulai = Carbon::parse($izinFullDay->tanggal_mulai)->format('d-m-Y');
            $tglSelesai = Carbon::parse($izinFullDay->tanggal_selesai)->format('d-m-Y');
            
            return [
                'available' => false,
                'message' => "Anda tidak dapat melakukan absensi karena sedang dalam masa izin {$izinFullDay->jenis_izin} dari {$tglMulai} sampai {$tglSelesai}."
            ];
        }
        
        // Cek apakah karyawan memiliki status alpha
        $presensi = Presensi::where('karyawan_id', $karyawanId)
            ->where('tanggal', $tanggal)
            ->where('status', 'alpha')
            ->first();
        
        if ($presensi) {
            return [
                'available' => false,
                'message' => 'Anda tidak dapat melakukan absensi karena memiliki status alpha pada hari ini.'
            ];
        }
        
        return [
            'available' => true,
            'message' => ''
        ];
    }

    /**
     * Generate automatic holiday entries for Sundays and national holidays
     *
     * @param int $karyawanId
     * @param string $startDate
     * @param string $endDate
     * @return void
     */
    private function generateHolidayEntries($karyawanId, $startDate, $endDate)
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();
        
        // Loop through all days in the selected month
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $tanggal = $date->format('Y-m-d');
            $isSunday = $date->isDayOfWeek(Carbon::SUNDAY);
            $hariLibur = HariLibur::where('tanggal', $tanggal)->first();
            
            // If it's Sunday or a national holiday
            if ($isSunday || $hariLibur) {
                // Check if an entry already exists for this date
                $existing = Presensi::where('karyawan_id', $karyawanId)
                    ->where('tanggal', $tanggal)
                    ->first();
                
                // Prepare keterangan based on holiday type
                $keterangan = $isSunday ? 'Hari Minggu (Libur)' : 'Hari Libur: ' . $hariLibur->keterangan;
                
                // If no entry exists, create one with status "libur"
                if (!$existing) {
                    Presensi::create([
                        'karyawan_id' => $karyawanId,
                        'tanggal' => $tanggal,
                        'status' => 'libur',
                        'keterangan' => $keterangan
                    ]);
                } 
                // If entry exists but doesn't have "libur" status, update it
                elseif ($existing->status !== 'libur') {
                    $existing->update([
                        'status' => 'libur',
                        'keterangan' => $keterangan
                    ]);
                }
            }
        }
    }
    
    /**
     * Get employee photo based on authenticated user
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFotoKaryawan()
    {
        $user = Auth::user();
        $timestamp = time();
        
        Log::info('[' . $timestamp . '] Mencari foto untuk user: ' . $user->id);
        
        // Add anti-cache headers
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        
        if (!$karyawan) {
            Log::warning('[' . $timestamp . '] Foto tidak ditemukan untuk user: ' . $user->id);
            return response()->json(['success' => false, 'message' => 'Foto tidak ditemukan'], 404);
        }
        
        Log::info('[' . $timestamp . '] Data karyawan ditemukan: ' . $karyawan->nama);// Try to find photo using stored path
        if ($karyawan->foto) {
            Log::info('[' . $timestamp . '] Foto karyawan ditemukan: ' . $karyawan->foto);
            
            $path = $karyawan->foto;
            
            // Add prefix if needed
            if (strpos($path, 'fotos/') !== 0) {
                $path = 'fotos/' . $path;
            }
            
            Log::info('[' . $timestamp . '] Mencoba path: ' . $path);
            
            if (Storage::disk('public')->exists($path)) {
                Log::info('[' . $timestamp . '] Foto ditemukan di path: ' . $path);
                $imageData = Storage::disk('public')->get($path);
                $base64Image = base64_encode($imageData);
                
                return response()->json([
                    'success' => true, 
                    'foto' => $base64Image,
                    'timestamp' => $timestamp,
                    'userId' => $user->id
                ]);
            } else {
                Log::warning('[' . $timestamp . '] Foto tidak ditemukan di path: ' . $path);
            }
        }
        
        // Search in photos folder
        $files = Storage::disk('public')->files('fotos');
        Log::info('[' . $timestamp . '] Mencari di folder fotos, ditemukan ' . count($files) . ' file');
        
        // Try to match files by employee identifiers
        foreach ($files as $file) {
            if (strpos($file, (string)$karyawan->nik) !== false || 
                strpos($file, (string)$user->id) !== false ||
                strpos($file, (string)$karyawan->id) !== false) {
                
                Log::info('[' . $timestamp . '] Foto ditemukan dengan pattern matching: ' . $file);
                $imageData = Storage::disk('public')->get($file);
                $base64Image = base64_encode($imageData);
                
                return response()->json([
                    'success' => true, 
                    'foto' => $base64Image,
                    'timestamp' => $timestamp,
                    'userId' => $user->id
                ]);
            }
        }
        
        Log::warning('[' . $timestamp . '] Tidak ada foto yang cocok untuk karyawan: ' . $karyawan->nama);
        return response()->json(['success' => false, 'message' => 'Foto tidak ditemukan'], 404);
    }

    /**
     * Store attendance record
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        Log::info('Upaya absensi oleh ' . $user->name . ' (ID: ' . $user->id . ') pada ' . Carbon::now());
        
        // Get current time, using client timestamp if available
        $now = $this->getCurrentTime($request);
        
        $today = $now->format('Y-m-d');
        $timeFormatted = $now->format('H:i:s');
        
        // Get employee data
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        
        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Data karyawan tidak ditemukan.');
        }
        
        // Check if employee can do attendance today
        $availabilityCheck = $this->checkAbsensiAvailability($karyawan->id, $today);
        
        if (!$availabilityCheck['available']) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', $availabilityCheck['message']);
        }
        
        // Get office settings
        $settingKantor = SettingKantor::first();
        if (!$settingKantor) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Pengaturan kantor belum dikonfigurasi!');
        }
        
        // Validate location
        if (!$this->validateLocation($request, $settingKantor)) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Anda berada di luar radius kantor! Jarak Anda: ' . 
                round($this->hitungJarak(
                    $request->lokasi ? explode(',', $request->lokasi)[0] : 0, 
                    $request->lokasi ? explode(',', $request->lokasi)[1] : 0, 
                    $settingKantor->latitude, 
                    $settingKantor->longitude
                )) . ' meter');
        }
        
        // Ensure directories exist
        $this->ensureDirectoriesExist();
        
        // Save temporary photo for verification
        $tempFile = $this->saveTempPhoto($request, $user);
        
        // Process attendance based on type
        if ($request->tipe == 'masuk') {
            return $this->processClockIn($request, $user, $today, $timeFormatted, $settingKantor, $tempFile);
        } elseif ($request->tipe == 'keluar') {
            return $this->processClockOut($request, $user, $karyawan, $today, $timeFormatted, $settingKantor, $tempFile);
        }
        
        // Delete temp file if type is invalid
        Storage::disk('public')->delete('presensi/temp/' . $tempFile);
        return redirect()->route('karyawan.dashboard')->with('error', 'Tipe absensi tidak valid!');
    }
    
    /**
     * Display attendance history
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    /**
 * Display attendance history
 * UPDATED: Menampilkan data izin yang disetujui, bukan cuti
 * 
 * @param  \Illuminate\Http\Request  $request
 * @return \Illuminate\View\View
 */
public function riwayat(Request $request)
{
    $user = Auth::user();
    
    // Get karyawan data
    $karyawan = Karyawan::where('user_id', $user->id)->first();
    
    if (!$karyawan) {
        return redirect()->route('karyawan.dashboard')
            ->with('error', 'Data karyawan tidak ditemukan.');
    }
    
    // Set default filter values
    $bulan = $request->input('bulan', Carbon::now()->month);
    $tahun = $request->input('tahun', Carbon::now()->year);
    
    // Generate start and end date of the month
    $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth()->format('Y-m-d');
    $endDate = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth()->format('Y-m-d');
    
    // Generate holiday entries for Sundays and national holidays
    $this->generateHolidayEntries($karyawan->id, $startDate, $endDate);
    
    // Apply filters if provided
    $presensiQuery = Presensi::where('karyawan_id', $karyawan->id);
    
    if ($request->has('bulan') || $request->has('tahun')) {
        $presensiQuery->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan);
    }
    
    $presensi = $presensiQuery->orderBy('tanggal', 'desc')->paginate(10);
    
    // TAMBAHAN: Verifikasi lokasi untuk setiap record presensi
    $settingKantor = SettingKantor::first();
    if ($settingKantor) {
        foreach ($presensi as $p) {
            // Verifikasi lokasi masuk
            if ($p->latitude_masuk && $p->longitude_masuk) {
                $jarakMasuk = $this->hitungJarak(
                    $p->latitude_masuk, 
                    $p->longitude_masuk, 
                    $settingKantor->latitude, 
                    $settingKantor->longitude
                );
                $p->verifikasi_lokasi_masuk = $jarakMasuk <= $settingKantor->radius_absensi;
                $p->jarak_masuk = round($jarakMasuk);
            } else {
                $p->verifikasi_lokasi_masuk = null;
                $p->jarak_masuk = null;
            }
            
            // Verifikasi lokasi keluar
            if ($p->latitude_keluar && $p->longitude_keluar) {
                $jarakKeluar = $this->hitungJarak(
                    $p->latitude_keluar, 
                    $p->longitude_keluar, 
                    $settingKantor->latitude, 
                    $settingKantor->longitude
                );
                $p->verifikasi_lokasi_keluar = $jarakKeluar <= $settingKantor->radius_absensi;
                $p->jarak_keluar = round($jarakKeluar);
            } else {
                $p->verifikasi_lokasi_keluar = null;
                $p->jarak_keluar = null;
            }
        }
    }
    
    // Get izin data yang disetujui (bukan cuti)
    $izinQuery = Izin::where('karyawan_id', $karyawan->id)
        ->where('status', 'Disetujui'); // Status 'Disetujui' sesuai dengan IzinController
        
    if ($request->has('bulan') || $request->has('tahun')) {
        $startOfMonth = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $endOfMonth = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();
        
        $izinQuery->where(function($query) use ($startOfMonth, $endOfMonth) {
            $query->whereBetween('tanggal_mulai', [$startOfMonth, $endOfMonth])
                ->orWhereBetween('tanggal_selesai', [$startOfMonth, $endOfMonth])
                ->orWhere(function($q) use ($startOfMonth, $endOfMonth) {
                    $q->where('tanggal_mulai', '<=', $startOfMonth)
                    ->where('tanggal_selesai', '>=', $endOfMonth);
                });
        });
    }
    
    $izin = $izinQuery->orderBy('tanggal_mulai', 'desc')->get();
    
    // Ensure directory exists
    if (!Storage::disk('public')->exists('presensi')) {
        Storage::disk('public')->makeDirectory('presensi');
    }
    
    // Check photo file existence
    foreach ($presensi as $p) {
        if ($p->foto_masuk) {
            $p->foto_masuk_exists = Storage::disk('public')->exists('presensi/' . $p->foto_masuk);
        }
        if ($p->foto_keluar) {
            $p->foto_keluar_exists = Storage::disk('public')->exists('presensi/' . $p->foto_keluar);
        }
    }
    
    // Prepare dropdown data
    $bulanList = $this->getBulanList();
    $tahunList = $this->getTahunList();
    
    // UPDATED: Kirim data settingKantor juga ke view
    return view('karyawan.presensi.riwayat', compact('presensi', 'izin', 'bulan', 'tahun', 'bulanList', 'tahunList', 'settingKantor'));
}
    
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
    
    /**
     * Get current time using client timestamp if available
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Carbon\Carbon
     */
    private function getCurrentTime(Request $request)
    {
        if ($request->has('client_timestamp')) {
            try {
                $clientTime = Carbon::parse($request->client_timestamp);
                Log::info('Menggunakan waktu client: ' . $clientTime);
                return $clientTime;
            } catch (\Exception $e) {
                Log::warning('Gagal parsing waktu client, menggunakan waktu server: ' . Carbon::now());
            }
        }
        
        $now = Carbon::now();
        Log::warning('Tidak ada timestamp client, menggunakan waktu server: ' . $now);
        return $now;
    }
    
    /**
     * Validate user location against office settings
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SettingKantor  $settingKantor
     * @return bool
     */
    private function validateLocation(Request $request, SettingKantor $settingKantor)
    {
        $jarak = $this->hitungJarak(
            $request->lokasi ? explode(',', $request->lokasi)[0] : 0, 
            $request->lokasi ? explode(',', $request->lokasi)[1] : 0, 
            $settingKantor->latitude, 
            $settingKantor->longitude
        );
        
        return $jarak <= $settingKantor->radius_absensi;
    }
    
    /**
     * Ensure required directories exist
     */
    private function ensureDirectoriesExist()
    {
        if (!Storage::disk('public')->exists('presensi')) {
            Storage::disk('public')->makeDirectory('presensi');
        }
        
        if (!Storage::disk('public')->exists('presensi/temp')) {
            Storage::disk('public')->makeDirectory('presensi/temp');
        }
    }
    
    /**
     * Save temporary photo for verification
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return string Temporary file name
     */
    private function saveTempPhoto(Request $request, $user)
    {
        $image = $request->image;
        $image = str_replace('data:image/jpeg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageData = base64_decode($image);
        
        $tempFile = 'temp_' . time() . '_' . $user->id . '.jpg';
        Storage::disk('public')->put('presensi/temp/' . $tempFile, $imageData);
        
        return $tempFile;
    }
    
    /**
     * Process clock-in attendance
     * UPDATED: Tambahkan logika untuk izin setengah hari
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @param  string  $today
     * @param  string  $timeFormatted
     * @param  \App\Models\SettingKantor  $settingKantor
     * @param  string  $tempFile
     * @return \Illuminate\Http\RedirectResponse
     */
    private function processClockIn(Request $request, $user, $today, $timeFormatted, $settingKantor, $tempFile)
    {
        // Get employee data
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        
        // Check if already clocked in today
        $cekAbsen = Presensi::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();
            
        if ($cekAbsen && $cekAbsen->jam_masuk) {
            Storage::disk('public')->delete('presensi/temp/' . $tempFile);
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Anda sudah melakukan absen masuk hari ini!');
        }
        
        // Save photo
        $fotoName = time() . '_' . $karyawan->id . '_masuk.jpg';
        Storage::disk('public')->move('presensi/temp/' . $tempFile, 'presensi/' . $fotoName);
        
        // Cek apakah ada izin setengah hari yang disetujui untuk hari ini
        $izinSetengahHari = Izin::where('karyawan_id', $karyawan->id)
            ->where('tanggal_mulai', $today)
            ->where('jenis_izin', 'izin setengah hari')
            ->where('status', 'Disetujui')
            ->first();
        
        $currentTime = Carbon::parse($timeFormatted);
        $jamMasuk = Carbon::createFromTime(8, 0, 0); // 08:00 WIB
        $batasIzinSetengahHari = Carbon::createFromTime(12, 0, 0); // 12:00 WIB
        
        $status = 'hadir';
        $keterangan = '';
        
        if ($izinSetengahHari) {
            // Jika ada izin setengah hari yang disetujui
            if ($currentTime->lte($batasIzinSetengahHari)) {
                // Masuk sebelum atau tepat jam 12:00 WIB - dianggap izin setengah hari
                $status = 'izin setengah hari';
                $keterangan = 'Izin setengah hari (masuk jam ' . $timeFormatted . ')';
                
                Log::info("Karyawan {$karyawan->id} masuk dengan izin setengah hari pada jam {$timeFormatted}");
            } else {
                // Masuk setelah jam 12:00 WIB - dianggap terlambat meskipun ada izin setengah hari
                $status = 'terlambat';
                $keterangan = 'Terlambat (masuk jam ' . $timeFormatted . ', melebihi batas izin setengah hari 12:00 WIB)';
                
                Log::info("Karyawan {$karyawan->id} terlambat meskipun ada izin setengah hari pada jam {$timeFormatted}");
            }
        } else {
            // Tidak ada izin setengah hari - logika normal
            if ($currentTime->greaterThan(Carbon::parse($settingKantor->jam_masuk))) {
                $status = 'terlambat';
                $keterangan = 'Terlambat (masuk jam ' . $timeFormatted . ', seharusnya ' . $settingKantor->jam_masuk . ')';
            } else {
                $status = 'hadir';
                $keterangan = 'Masuk tepat waktu (jam ' . $timeFormatted . ')';
            }
        }
        
        // Create or update attendance record
        $attendanceData = [
            'jam_masuk' => $timeFormatted,
            'status' => $status,
            'keterangan' => $keterangan,
            'latitude_masuk' => explode(',', $request->lokasi)[0],
            'longitude_masuk' => explode(',', $request->lokasi)[1],
            'foto_masuk' => $fotoName,
        ];
        
        if ($cekAbsen) {
            $cekAbsen->update($attendanceData);
        } else {
            $attendanceData['karyawan_id'] = $karyawan->id;
            $attendanceData['tanggal'] = $today;
            Presensi::create($attendanceData);
        }
        
        // Buat pesan yang berbeda berdasarkan status
        $message = '';
        if ($status === 'izin setengah hari') {
            $message = 'Absen masuk berhasil dengan status izin setengah hari pada jam ' . $timeFormatted . '. Batas masuk hingga jam 12:00 WIB.';
        } elseif ($status === 'terlambat' && $izinSetengahHari) {
            $message = 'Absen masuk berhasil, namun Anda terlambat karena masuk setelah batas izin setengah hari (12:00 WIB) pada jam ' . $timeFormatted . '.';
        } elseif ($status === 'terlambat') {
            $message = 'Absen masuk berhasil, namun Anda terlambat pada jam ' . $timeFormatted . '.';
        } else {
            $message = 'Absen masuk berhasil pada jam ' . $timeFormatted . '.';
        }
        
        return redirect()->route('karyawan.dashboard')
            ->with('success', $message);
    }
    
    /**
     * Process clock-out attendance
     * MODIFIED: Cek apakah sudah ada jam keluar dari pengajuan pulang awal
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @param  \App\Models\Karyawan  $karyawan
     * @param  string  $today
     * @param  string  $timeFormatted
     * @param  \App\Models\SettingKantor  $settingKantor
     * @param  string  $tempFile
     * @return \Illuminate\Http\RedirectResponse
     */
    private function processClockOut(Request $request, $user, $karyawan, $today, $timeFormatted, $settingKantor, $tempFile)
    {
        // Check if already clocked in today
        $cekAbsen = Presensi::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();
               
        if (!$cekAbsen) {
            Storage::disk('public')->delete('presensi/temp/' . $tempFile);
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Anda belum melakukan absen masuk hari ini!');
        }
           
        if ($cekAbsen->jam_keluar) {
            Storage::disk('public')->delete('presensi/temp/' . $tempFile);
            
            // Cek apakah jam keluar dari pengajuan pulang awal
            if (strpos($cekAbsen->keterangan, 'Pulang awal melalui pengajuan') !== false) {
                return redirect()->route('karyawan.dashboard')
                    ->with('error', 'Anda sudah melakukan absen keluar melalui pengajuan pulang awal!');
            } else {
                return redirect()->route('karyawan.dashboard')
                    ->with('error', 'Anda sudah melakukan absen keluar hari ini!');
            }
        }
           
        // Save photo
        $fotoName = time() . '_' . $karyawan->id . '_keluar.jpg';
        Storage::disk('public')->move('presensi/temp/' . $tempFile, 'presensi/' . $fotoName);
           
        // Parse koordinat
        $koordinat = explode(',', $request->lokasi);
        $latitude = $koordinat[0];
        $longitude = $koordinat[1];
           
        // STEP 1: SELALU CATAT JAM KELUAR TERLEBIH DAHULU
        $updateData = [
            'jam_keluar' => $timeFormatted,
            'latitude_keluar' => $latitude,
            'longitude_keluar' => $longitude,
            'foto_keluar' => $fotoName,
        ];
           
        $cekAbsen->update($updateData);
        
        Log::info("Jam keluar berhasil dicatat untuk karyawan {$karyawan->id} pada {$today} jam {$timeFormatted}");
           
        // STEP 2: CEK APAKAH INI PULANG AWAL (setelah jam keluar sudah dicatat)
        $cutoffTime = Carbon::createFromFormat('H:i:s', $settingKantor->jam_keluar);
        $checkoutTime = Carbon::createFromFormat('H:i:s', $timeFormatted);
           
        // Jika checkout sebelum jam keluar resmi, buat record pengajuan pulang awal
        if ($checkoutTime->lt($cutoffTime)) {
            $jamKeluarKantor = Carbon::parse($settingKantor->jam_keluar)->format('H:i');
            $alasan_izin = "Pulang awal pada jam {$timeFormatted} (sebelum jam keluar resmi {$jamKeluarKantor})";
            
            // STEP 3: Otomatis buat record pengajuan pulang awal
            $this->createAutoLeave($karyawan->id, $today, $alasan_izin, 'Pulang awal');
            
            // STEP 4: TAMBAHKAN KETERANGAN PULANG AWAL DI PRESENSI
            $cekAbsen->update([
                'keterangan' => "Pulang awal (keluar jam {$timeFormatted}, seharusnya {$jamKeluarKantor})"
            ]);
            
            Log::info("Pulang awal terdeteksi untuk karyawan {$karyawan->id}. Pengajuan otomatis dibuat.");
            
            $message = 'Absen keluar berhasil dicatat pada jam ' . $timeFormatted . '. Pengajuan izin pulang awal otomatis telah dibuat dan menunggu persetujuan.';
        } else {
            $message = 'Absen keluar berhasil pada jam ' . $timeFormatted;
        }
           
        return redirect()->route('karyawan.dashboard')
            ->with('success', $message);
    }
       
    /**
     * Membuat record pengajuan pulang awal otomatis
     * MODIFIED: Lebih jelas dalam konteks dan logging
     * 
     * @param int $karyawanId
     * @param string $tanggal
     * @param string $alasan
     * @param string $jenisCuti
     */
    /* private function createAutoLeave($karyawanId, $tanggal, $alasan, $jenisCuti = 'izin')
    {
        try {
            // Cek apakah sudah ada pengajuan untuk tanggal ini
            $existingCuti = Cuti::where('karyawan_id', $karyawanId)
                ->where('tanggal_mulai', $tanggal)
                ->where('tanggal_selesai', $tanggal)
                ->where('jenis_cuti', $jenisCuti)
                ->first();
               
            if (!$existingCuti) {
                $cutiData = [
                    'karyawan_id' => $karyawanId,
                    'jenis_cuti' => $jenisCuti,
                    'tanggal_mulai' => $tanggal,
                    'tanggal_selesai' => $tanggal,
                    'jumlah_hari' => 1,
                    'alasan_cuti' => $alasan,
                    'status' => 'pending', // Status pending menunggu approval
                    'created_at' => now(),
                    'updated_at' => now()
                ];
                   
                Log::info('Creating auto leave request with data: ' . json_encode($cutiData));
                   
                $cuti = Cuti::create($cutiData);
                   
                Log::info("Auto leave request created successfully with ID: {$cuti->id} for employee ID: {$karyawanId} on {$tanggal}");
                
                // PENTING: Jam keluar sudah dicatat di presensi, pengajuan ini hanya untuk approval administrasi
                Log::info("IMPORTANT: Attendance clock-out time has been recorded. This leave request is for administrative approval only.");
                
            } else {
                Log::info("Auto leave request already exists for employee ID: {$karyawanId} on {$tanggal}");
            }
        } catch (\Exception $e) {
            Log::error('Failed to create auto leave request: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
        }
    } */
    
    /**
     * Create automatic "libur" entries for Sundays in presensi table
     * If run on a scheduled task, this can automatically populate Sundays as holidays
     * 
     * @param int $karyawanId
     * @param string $date
     * @return bool
     */
    public function createHoliday($karyawanId, $date = null)
    {
        try {
            // Use current date if not specified
            if (!$date) {
                $date = Carbon::now()->format('Y-m-d');
            }
            
            $dateObj = Carbon::parse($date);
            
            // Check if it's a holiday (Sunday or national holiday)
            $isSunday = $dateObj->isDayOfWeek(Carbon::SUNDAY);
            $hariLibur = HariLibur::where('tanggal', $date)->first();
            
            if (!$isSunday && !$hariLibur) {
                return false;
            }
            
            // Prepare keterangan based on holiday type
            $keterangan = $isSunday ? 'Hari Minggu (Libur)' : 'Hari Libur: ' . $hariLibur->keterangan;
            
            // Check if entry already exists
            $existing = Presensi::where('karyawan_id', $karyawanId)
                ->where('tanggal', $date)
                ->first();
            
            if (!$existing) {
                // Create a new "libur" entry
                Presensi::create([
                    'karyawan_id' => $karyawanId,
                    'tanggal' => $date,
                    'status' => 'libur',
                    'keterangan' => $keterangan
                ]);
                
                Log::info('Created holiday record for employee ID: ' . $karyawanId . ' on ' . $date);
                return true;
            } else if ($existing->status !== 'libur') {
                // Update existing entry to "libur" if not already
                $existing->update([
                    'status' => 'libur',
                    'keterangan' => $keterangan
                ]);
                
                Log::info('Updated record to holiday for employee ID: ' . $karyawanId . ' on ' . $date);
                return true;
            }
            
            return false;
        } catch (\Exception $e) {
            Log::error('Failed to create holiday: ' . $e->getMessage());
            return false;
        }
    }
       
    /**
     * Get month list for dropdown
     * 
     * @return array
     */
    private function getBulanList()
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
    }
       
    /**
     * Get year list for dropdown (last 5 years)
     * 
     * @return array
     */
    private function getTahunList()
    {
        $tahunList = [];
        $tahunSekarang = Carbon::now()->year;
           
        for ($i = $tahunSekarang - 4; $i <= $tahunSekarang; $i++) {
            $tahunList[$i] = $i;
        }
           
        return $tahunList;
    }
}