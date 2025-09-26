<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Notification;

class IzinStatusController extends Controller
{
    public function status()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();
        
        // Ambil data karyawan terkait berdasarkan user_id
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        
        if (!$karyawan) {
            return redirect()->back()->with('error', 'Data karyawan tidak ditemukan');
        }
        
        // Ambil data izin berdasarkan karyawan yang sedang login
        $izins = Izin::where('karyawan_id', $karyawan->id)
                     ->orderBy('created_at', 'desc')
                     ->get();
        
        // Tambahkan informasi tambahan untuk setiap izin
        foreach ($izins as $izin) {
            // Format tanggal ke format lokal
            $izin->tanggal_mulai_formatted = Carbon::parse($izin->tanggal_mulai)->format('d-m-Y');
            $izin->tanggal_selesai_formatted = Carbon::parse($izin->tanggal_selesai)->format('d-m-Y');
            
            // Tambahkan informasi status dengan warna (pakai D kapital untuk 'Disetujui')
            switch ($izin->status) {
                case 'pending':
                    $izin->status_badge = 'warning';
                    $izin->status_text = 'Menunggu';
                    break;
                case 'Disetujui':
                    $izin->status_badge = 'success';
                    $izin->status_text = 'Disetujui';
                    break;
                case 'Ditolak':
                    $izin->status_badge = 'danger';
                    $izin->status_text = 'Ditolak';
                    break;
                case 'dibatalkan':
                    $izin->status_badge = 'secondary';
                    $izin->status_text = 'Dibatalkan';
                    break;
                default:
                    $izin->status_badge = 'secondary';
                    $izin->status_text = ucfirst($izin->status);
            }
        }

        // Tampilkan status izin yang hanya milik karyawan yang sedang login
        return view('karyawan.izin.status', compact('izins', 'karyawan'));
    }
    
    public function cancel(Izin $izin)
    {
        // Ambil data user yang sedang login
        $user = Auth::user();
        
        // Ambil data karyawan terkait berdasarkan user_id
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        
        if (!$karyawan) {
            return redirect()->back()->with('error', 'Data karyawan tidak ditemukan');
        }
        
        // Pastikan izin milik karyawan yang sedang login
        if ($izin->karyawan_id != $karyawan->id) {
            return redirect()->back()->with('error', 'Anda tidak berhak membatalkan pengajuan izin ini');
        }
        
        // Hanya bisa membatalkan izin yang masih pending
        if ($izin->status != 'pending') {
            return redirect()->back()->with('error', 'Hanya pengajuan izin dengan status menunggu yang dapat dibatalkan');
        }
        
        // Update status izin menjadi dibatalkan
        $izin->status = 'dibatalkan';
        $izin->save();
        
        return redirect()->back()->with('success', 'Pengajuan izin berhasil dibatalkan');
    }
}