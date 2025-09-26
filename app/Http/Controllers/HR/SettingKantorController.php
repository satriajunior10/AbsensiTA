<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SettingKantor;
use App\Models\HariLibur;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SettingKantorController extends Controller
{
    public function index()
    {
        // Ambil setting pertama atau buat jika belum ada
        $setting = SettingKantor::first();
        if (!$setting) {
            $setting = SettingKantor::create([
                'nama_kantor' => 'RedCard Batam',
                'alamat_kantor' => 'Alamat Kantor',
                'latitude' => '0',
                'longitude' => '0',
                'radius_absensi' => 100,
                'jam_masuk' => '08:00:00',
                'jam_keluar' => '17:00:00',
            ]);
        }
        
        $hariLibur = HariLibur::orderBy('tanggal', 'asc')->get();
        
        return view('hr.setting-kantor', compact('setting', 'hariLibur'));
    }

    public function update(Request $request)
    {
        // Tambahkan logging untuk debugging
        Log::info('Update Setting Kantor Request:', $request->all());
        
        $request->validate([
            'nama_kantor' => 'required|string|max:255',
            'alamat_kantor' => 'required|string',
            'latitude' => 'required|string',
            'longitude' => 'required|string',
            'radius_absensi' => 'required|integer|min:1',
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
        ]);

        DB::beginTransaction();
        
        try {
            $setting = SettingKantor::first();
            if (!$setting) {
                $setting = new SettingKantor();
            }

            $setting->nama_kantor = $request->nama_kantor;
            $setting->alamat_kantor = $request->alamat_kantor;
            $setting->latitude = $request->latitude;
            $setting->longitude = $request->longitude;
            $setting->radius_absensi = $request->radius_absensi;
            $setting->jam_masuk = $request->jam_masuk;
            $setting->jam_keluar = $request->jam_keluar;
            $setting->save();
            
            DB::commit();
            
            Log::info('Setting kantor berhasil disimpan', ['id' => $setting->id]);
            
            return redirect()->route('hr.setting-kantor')->with('success', 'Pengaturan kantor berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error saat menyimpan setting kantor: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('hr.setting-kantor')
                ->with('error', 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    /**
     * Tambah hari libur nasional
     */
    public function tambahHariLibur(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        
        try {
            // Hapus kode yang menggunakan setting_kantor_id
            $hariLibur = new HariLibur();
            $hariLibur->tanggal = $request->tanggal;
            $hariLibur->keterangan = $request->keterangan;
            $hariLibur->save();
            
            DB::commit();
            
            return redirect()->route('hr.setting-kantor')->with('success', 'Hari libur nasional berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error saat menambah hari libur: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return redirect()->route('hr.setting-kantor')
                ->with('error', 'Terjadi kesalahan saat menambah hari libur: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    /**
     * Hapus hari libur nasional
     */
    public function hapusHariLibur($id)
    {
        DB::beginTransaction();
        
        try {
            $hariLibur = HariLibur::findOrFail($id);
            $hariLibur->delete();
            
            DB::commit();
            
            return redirect()->route('hr.setting-kantor')->with('success', 'Hari libur nasional berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error saat menghapus hari libur: ' . $e->getMessage());
            
            return redirect()->route('hr.setting-kantor')->with('error', 'Terjadi kesalahan saat menghapus hari libur: ' . $e->getMessage());
        }
    }
}