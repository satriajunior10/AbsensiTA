<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use App\Models\Presensi;
use App\Models\Karyawan;
use App\Models\SettingKantor;
use Carbon\Carbon;
use Illuminate\Routing\Controller; // Ganti dengan Controller Laravel

class PresensiController extends Controller
{
    public function absenMasuk()
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        $today = Carbon::now()->format('Y-m-d');
        
        $cekAbsen = Presensi::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();
            
        if ($cekAbsen) {
            return redirect()->route('karyawan.dashboard')->with('error', 'Anda sudah melakukan absen masuk hari ini!');
        }
        
        $settingKantor = SettingKantor::first();
        
        return view('karyawan.presensi.masuk', compact('karyawan', 'settingKantor'));
    }
    
    public function storeAbsenMasuk(Request $request)
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        $today = Carbon::now()->format('Y-m-d');
        $now = Carbon::now()->format('H:i:s');
        
        $settingKantor = SettingKantor::first();
        
        // Validasi lokasi
        $jarak = $this->hitungJarak(
            $request->latitude, 
            $request->longitude, 
            $settingKantor->latitude, 
            $settingKantor->longitude
        );
        
        if ($jarak > $settingKantor->radius_absensi) {
            return redirect()->route('karyawan.dashboard')->with('error', 'Anda berada di luar radius kantor!');
        }
        
        // Validasi wajah
        $match = $this->verifikasiWajah($request->foto, $karyawan->face_data);
        
        if (!$match) {
            return redirect()->route('karyawan.dashboard')->with('error', 'Verifikasi wajah gagal!');
        }
        
        // Cek keterlambatan
        $status = 'hadir';
        if (Carbon::parse($now)->greaterThan(Carbon::parse($settingKantor->jam_masuk))) {
            $status = 'terlambat';
        }
        
        // Simpan foto
        $fotoBase64 = $request->foto;
        $fotoName = time() . '_' . $karyawan->id . '_masuk.jpg';
        $image = Image::make($fotoBase64)->resize(300, null, function ($constraint) {
            $constraint->aspectRatio();
        });
        $path = 'public/presensi/' . $fotoName;
        Storage::put($path, $image->encode('jpg', 90));
        
        // Simpan presensi
        Presensi::create([
            'karyawan_id' => $karyawan->id,
            'tanggal' => $today,
            'jam_masuk' => $now,
            'status' => $status,
            'latitude_masuk' => $request->latitude,
            'longitude_masuk' => $request->longitude,
            'foto_masuk' => $fotoName,
        ]);
        
        return redirect()->route('karyawan.dashboard')->with('success', 'Absen masuk berhasil!');
    }
    
    public function absenKeluar()
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        $today = Carbon::now()->format('Y-m-d');
        
        $presensi = Presensi::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();
            
        if (!$presensi) {
            return redirect()->route('karyawan.dashboard')->with('error', 'Anda belum melakukan absen masuk hari ini!');
        }
        
        if ($presensi->jam_keluar) {
            return redirect()->route('karyawan.dashboard')->with('error', 'Anda sudah melakukan absen keluar hari ini!');
        }
        
        $settingKantor = SettingKantor::first();
        
        return view('karyawan.presensi.keluar', compact('karyawan', 'presensi', 'settingKantor'));
    }
    
    public function storeAbsenKeluar(Request $request)
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        $today = Carbon::now()->format('Y-m-d');
        $now = Carbon::now()->format('H:i:s');
        
        $presensi = Presensi::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();
            
        $settingKantor = SettingKantor::first();
        
        // Validasi lokasi
        $jarak = $this->hitungJarak(
            $request->latitude, 
            $request->longitude, 
            $settingKantor->latitude, 
            $settingKantor->longitude
        );
        
        if ($jarak > $settingKantor->radius_absensi) {
            return redirect()->route('karyawan.dashboard')->with('error', 'Anda berada di luar radius kantor!');
        }
        
        // Validasi wajah
        $match = $this->verifikasiWajah($request->foto, $karyawan->face_data);
        
        if (!$match) {
            return redirect()->route('karyawan.dashboard')->with('error', 'Verifikasi wajah gagal!');
        }
        
        // Simpan foto
        $fotoBase64 = $request->foto;
        $fotoName = time() . '_' . $karyawan->id . '_keluar.jpg';
        $image = Image::make($fotoBase64)->resize(300, null, function ($constraint) {
            $constraint->aspectRatio();
        });
        $path = 'public/presensi/' . $fotoName;
        Storage::put($path, $image->encode('jpg', 90));
        
        // Update presensi
        $presensi->update([
            'jam_keluar' => $now,
            'latitude_keluar' => $request->latitude,
            'longitude_keluar' => $request->longitude,
            'foto_keluar' => $fotoName,
        ]);
        
        return redirect()->route('karyawan.dashboard')->with('success', 'Absen keluar berhasil!');
    }
    
    protected function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        
        // Convert miles to meters
        return $miles * 1609.344;
    }
    
    protected function verifikasiWajah($fotoCapture, $faceData)
    {
        // Simulasi verifikasi wajah
        // Pada implementasi nyata, gunakan library face recognition seperti face-api.js
        return true;
    }
}
