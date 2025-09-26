<?php

namespace App\Http\Controllers\Pimpinan;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Presensi;
use App\Models\Izin; // Ganti dari Cuti ke Izin
use App\Models\Gaji;
use App\Models\HariLibur;
use App\Models\Notification;
use App\Models\SettingKantor; // TAMBAHAN untuk verifikasi lokasi
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::now()->format('Y-m-d');
        $totalKaryawan = Karyawan::count();
        $hadir = Presensi::where('tanggal', $today)->where('status', 'hadir')->count();
        $terlambat = Presensi::where('tanggal', $today)->where('status', 'terlambat')->count();
        $izin = Presensi::where('tanggal', $today)->where('status', 'izin')->count();
        
        // Hitung izin yang disetujui dari tabel Izin, bukan dari presensi
        $izinDisetujui = Izin::where('status', 'disetujui')
            ->where(function($query) use ($today) {
                $query->whereDate('tanggal_mulai', '<=', $today)
                      ->whereDate('tanggal_selesai', '>=', $today);
            })
            ->count();
        
        $menungguPersetujuan = Izin::where('status', 'pending')->count(); // Ganti dari Cuti ke Izin
        
        // Ambil notifikasi untuk user pimpinan
        $user = Auth::user();
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        return view('pimpinan.dashboard', compact(
            'totalKaryawan', 
            'hadir', 
            'terlambat', 
            'izin',
            'izinDisetujui', 
            'menungguPersetujuan',
            'notifications',
            'unreadCount'
        ));
    }
    
    public function daftarCuti()
    {
        $pengajuanCuti = Izin::with('karyawan')->orderBy('created_at', 'desc')->get(); // Ganti dari Cuti ke Izin
        
        // Ambil notifikasi untuk user pimpinan
        $user = Auth::user();
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
            
        return view('pimpinan.cuti.index', compact('pengajuanCuti', 'notifications', 'unreadCount'));
    }
    
    public function laporanPresensi(Request $request)
    {
        // Default ke bulan dan tahun saat ini jika tidak ada filter
        $bulan = (int)$request->input('bulan', Carbon::now()->month);
        $tahun = (int)$request->input('tahun', Carbon::now()->year);
        
        // Ambil daftar karyawan
        $karyawans = Karyawan::all();
        
        // Ambil data hari libur nasional untuk bulan dan tahun yang dipilih
        $hariLiburNasional = HariLibur::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->count();
        
        // Hitung jumlah hari Minggu dalam bulan tersebut
        $awalBulan = Carbon::createFromDate($tahun, $bulan, 1);
        $akhirBulan = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();
        
        $jumlahHariMinggu = 0;
        $period = CarbonPeriod::create($awalBulan, $akhirBulan);
        
        foreach ($period as $date) {
            if ($date->dayOfWeek === Carbon::SUNDAY) {
                $jumlahHariMinggu++;
            }
        }
        
        $data = [];
        
        // Membuat data untuk dropdown bulan
        $bulanList = [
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
        
        // Membuat data untuk dropdown tahun (5 tahun terakhir)
        $tahunList = [];
        $tahunSekarang = Carbon::now()->year;
        for ($i = $tahunSekarang - 4; $i <= $tahunSekarang; $i++) {
            $tahunList[$i] = $i;
        }
        
        foreach ($karyawans as $karyawan) {
            $hadir = Presensi::where('karyawan_id', $karyawan->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'hadir')
                ->count();
                
            $terlambat = Presensi::where('karyawan_id', $karyawan->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'terlambat')
                ->count();
                
            $alpha = Presensi::where('karyawan_id', $karyawan->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'alpha')
                ->count();
                
            // PERBAIKAN: Hitung izin yang disetujui dari tabel Izin, bukan dari presensi
            $izinDisetujui = Izin::where('karyawan_id', $karyawan->id)
                ->where('status', 'disetujui')
                ->where(function($query) use ($awalBulan, $akhirBulan) {
                    // Izin yang overlap dengan bulan yang dipilih
                    $query->where(function($q) use ($awalBulan, $akhirBulan) {
                        // Izin dimulai dalam bulan ini
                        $q->whereBetween('tanggal_mulai', [$awalBulan, $akhirBulan])
                          // Atau izin berakhir dalam bulan ini
                          ->orWhereBetween('tanggal_selesai', [$awalBulan, $akhirBulan])
                          // Atau izin mencakup seluruh bulan ini
                          ->orWhere(function($q2) use ($awalBulan, $akhirBulan) {
                              $q2->where('tanggal_mulai', '<=', $awalBulan)
                                 ->where('tanggal_selesai', '>=', $akhirBulan);
                          });
                    });
                })
                ->get();
            
            // Hitung total hari izin dalam bulan ini
            $totalHariIzin = 0;
            foreach ($izinDisetujui as $izin) {
                $mulai = Carbon::parse($izin->tanggal_mulai);
                $selesai = Carbon::parse($izin->tanggal_selesai);
                
                // Pastikan tanggal dalam range bulan yang dipilih
                $mulaiEfektif = $mulai->lt($awalBulan) ? $awalBulan : $mulai;
                $selesaiEfektif = $selesai->gt($akhirBulan) ? $akhirBulan : $selesai;
                
                // Hitung selisih hari (inclusive)
                $hariIzin = $mulaiEfektif->diffInDays($selesaiEfektif) + 1;
                $totalHariIzin += $hariIzin;
            }
            
            // Untuk backward compatibility, tetap hitung cuti dari presensi (jika masih digunakan)
            $cuti = Presensi::where('karyawan_id', $karyawan->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'cuti')
                ->count();
                
            $data[] = [
                'karyawan' => $karyawan,
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'izin' => $totalHariIzin, // Gunakan izin yang dihitung dari tabel Izin
                'cuti' => $cuti, // Tetap ada untuk backward compatibility
                'alpha' => $alpha
            ];
        }
        
        // Ambil notifikasi untuk user pimpinan
        $user = Auth::user();
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        return view('pimpinan.daftarhadir', compact('data', 'bulan', 'tahun', 'bulanList', 'tahunList', 'notifications', 'unreadCount'));
    }
    
    /**
     * Display employee attendance detail DENGAN VERIFIKASI LOKASI
     */
    public function detailKehadiran(Request $request, $id)
    {
        // Konversi ke integer untuk memastikan komparasi yang benar
        $bulan = (int)$request->input('bulan', Carbon::now()->month);
        $tahun = (int)$request->input('tahun', Carbon::now()->year);
        
        // Cari karyawan
        $karyawan = Karyawan::findOrFail($id);
        
        // Ambil presensi karyawan untuk bulan dan tahun yang dipilih dengan paginasi
        $presensi = Presensi::where('karyawan_id', $karyawan->id)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal', 'desc')
            ->paginate(10); // Paginasi 10 item per halaman
        
        // Pertahankan parameter filter di URL paginasi
        $presensi->appends(['bulan' => $bulan, 'tahun' => $tahun]);
        
        // ===== TAMBAHAN: VERIFIKASI LOKASI =====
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
        // ===== AKHIR TAMBAHAN VERIFIKASI LOKASI =====
        
        // Get approved leaves for the employee in the selected month/year
        $izin = Izin::where('karyawan_id', $karyawan->id) // Ganti dari Cuti ke Izin
            ->where('status', 'disetujui')
            ->where(function($query) use ($bulan, $tahun) {
                // Leaves starting or ending in the selected month
                $query->whereYear('tanggal_mulai', $tahun)
                      ->whereMonth('tanggal_mulai', $bulan)
                      ->orWhere(function($q) use ($bulan, $tahun) {
                          $q->whereYear('tanggal_selesai', $tahun)
                            ->whereMonth('tanggal_selesai', $bulan);
                      });
            })
            ->get();
        
        // Prepare month dropdown data
        $bulanList = [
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
        
        // Prepare year dropdown data (last 5 years)
        $tahunList = [];
        $tahunSekarang = Carbon::now()->year;
        for ($i = $tahunSekarang - 4; $i <= $tahunSekarang; $i++) {
            $tahunList[$i] = $i;
        }
        
        // Ambil notifikasi untuk user pimpinan
        $user = Auth::user();
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        return view('pimpinan.detailkehadiran', compact(
            'karyawan', 
            'presensi', 
            'izin', // Ganti dari 'cuti' ke 'izin'
            'bulan', 
            'tahun', 
            'bulanList', 
            'tahunList',
            'notifications',
            'unreadCount'
        ));
    }
    
    /**
     * Calculate distance between two coordinates
     * TAMBAHAN METHOD untuk verifikasi lokasi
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
}