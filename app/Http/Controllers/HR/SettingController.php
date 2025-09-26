<?php

namespace App\Http\Controllers\HR;

use Illuminate\Routing\Controller; // Ganti dengan Controller Laravel
use Illuminate\Http\Request;
use App\Models\SettingKantor;

class SettingController extends Controller
{
    public function index()
    {
        $setting = SettingKantor::first();
        return view('hr.setting.index', compact('setting'));
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'nama_kantor' => 'required',
            'alamat_kantor' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'radius_absensi' => 'required|numeric|min:10',
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
        ]);
        
        $setting = SettingKantor::first();
        $setting->update([
            'nama_kantor' => $request->nama_kantor,
            'alamat_kantor' => $request->alamat_kantor,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius_absensi' => $request->radius_absensi,
            'jam_masuk' => $request->jam_masuk,
            'jam_keluar' => $request->jam_keluar,
        ]);
        
        return redirect()->route('hr.setting.index')->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
