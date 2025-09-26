<?php

namespace App\Http\Controllers\HR;

use Illuminate\Routing\Controller; // Ganti dengan Controller Laravel
use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Presensi;
use App\Models\Izin; // Ganti dari Cuti ke Izin
use App\Models\SettingKantor;
use App\Models\Jabatan;
use App\Models\Gaji;
use Carbon\Carbon;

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
        
        $alpha = Presensi::where('tanggal', $today)->where('status', 'alpha')->count();
        
        return view('hr.dashboard', compact('totalKaryawan', 'hadir', 'terlambat', 'izin', 'izinDisetujui', 'alpha'));
    }
    
    public function daftarKaryawan()
    {
        $karyawans = Karyawan::with('jabatan', 'user')->get();
        return view('hr.karyawan.index', compact('karyawans'));
    }
    
    public function settingKantor()
    {
        $setting = SettingKantor::first();
        return view('hr.setting', compact('setting'));
    }
    
    public function daftarHadir(Request $request)
    {
        $tanggal = $request->tanggal ?? Carbon::now()->format('Y-m-d');
        
        $presensis = Presensi::with('karyawan')
            ->where('tanggal', $tanggal)
            ->get();
            
        return view('hr.presensi.index', compact('presensis', 'tanggal'));
    }
    
    public function laporanGaji(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->month;
        $tahun = $request->tahun ?? Carbon::now()->year;
        
        $gajis = Gaji::with('karyawan')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get();
            
        return view('hr.gaji.index', compact('gajis', 'bulan', 'tahun'));
    }
}