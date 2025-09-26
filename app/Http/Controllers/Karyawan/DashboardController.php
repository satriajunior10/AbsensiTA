<?php

namespace App\Http\Controllers\Karyawan;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Presensi;
use App\Models\Karyawan;
use App\Models\Cuti;
use App\Models\SettingKantor;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Check if Karyawan data exists for the logged-in user
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        
        if (!$karyawan) {
            // If no Karyawan found, redirect with an error message or fallback view
            return redirect()->route('profile')->with('error', 'Karyawan data not found');
        }

        $today = Carbon::now()->format('Y-m-d');
        
        // Check if there's a record of today's presence
        $presensiToday = Presensi::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();
        
        $settingKantor = SettingKantor::first();
        
        return view('karyawan.dashboard', compact('karyawan', 'presensiToday', 'settingKantor'));
    }
    
    public function profile()
    {
        $user = Auth::user();
        
        // Load Karyawan and Jabatan with the user ID
        $karyawan = Karyawan::where('user_id', $user->id)->with('jabatan')->first();
        
        if (!$karyawan) {
            return redirect()->route('home')->with('error', 'Profile data not found');
        }

        return view('karyawan.profile', compact('karyawan'));
    }
    
    public function historyKehadiran(Request $request)
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        
        if (!$karyawan) {
            return redirect()->route('profile')->with('error', 'Karyawan data not found');
        }

        $bulan = $request->bulan ?? Carbon::now()->month;
        $tahun = $request->tahun ?? Carbon::now()->year;

        $presensis = Presensi::where('karyawan_id', $karyawan->id)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();
        
        return view('karyawan.history', compact('presensis', 'bulan', 'tahun'));
    }
}
