<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Izin;
use App\Models\Karyawan;
use App\Models\Presensi;
use App\Models\Notification;
use App\Models\User;
use App\Http\Controllers\Pimpinan\NotificationController as PimpinanNotificationController;
use Carbon\Carbon;

class IzinController extends Controller
{
    // Menampilkan daftar pengajuan izin
    public function index()
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();

        $pengajuanIzin = Izin::where('karyawan_id', $karyawan->id)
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

        return view('karyawan.izin.index', compact('karyawan', 'pengajuanIzin', 'notifications', 'unreadCount'));
    }

    // Menampilkan form pengajuan izin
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

        // Kirim data karyawan ke tampilan
        return view('karyawan.izin.izin', compact('karyawan', 'notifications', 'unreadCount'));
    }

    // Menyimpan pengajuan izin
    public function store(Request $request)
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();

        // Validasi input - FOTO WAJIB DIISI
        $request->validate([
            'jenis_izin' => 'required|string|in:sakit,izin,izin setengah hari',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan_izin' => 'required|string|min:10',
            'foto' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048', // WAJIB DIISI
        ], [
            // Custom error messages
            'jenis_izin.required' => 'Jenis izin harus dipilih.',
            'jenis_izin.in' => 'Jenis izin yang dipilih tidak valid.',
            'tanggal_mulai.required' => 'Tanggal mulai harus diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh kurang dari hari ini.',
            'tanggal_selesai.required' => 'Tanggal selesai harus diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh kurang dari tanggal mulai.',
            'alasan_izin.required' => 'Alasan izin harus diisi.',
            'alasan_izin.min' => 'Alasan izin minimal 10 karakter.',
            'foto.required' => 'Dokumen pendukung wajib diupload!',
            'foto.file' => 'File yang diupload tidak valid.',
            'foto.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'foto.max' => 'Ukuran file maksimal 2MB.',
        ]);

        // Validasi tambahan untuk memastikan file benar-benar ada
        if (!$request->hasFile('foto')) {
            return redirect()->back()
                ->withErrors(['foto' => 'Dokumen pendukung wajib diupload!'])
                ->withInput();
        }

        // Validasi file yang diupload
        $file = $request->file('foto');
        if (!$file->isValid()) {
            return redirect()->back()
                ->withErrors(['foto' => 'File yang diupload tidak valid atau rusak.'])
                ->withInput();
        }

        // Konversi tanggal
        $tanggalMulai = Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($request->tanggal_selesai);

        // Validasi khusus untuk izin setengah hari
        if ($request->jenis_izin === 'izin setengah hari') {
            if ($tanggalMulai->format('Y-m-d') !== $tanggalSelesai->format('Y-m-d')) {
                return redirect()->back()
                    ->withErrors(['tanggal_selesai' => 'Izin setengah hari hanya untuk satu hari yang sama.'])
                    ->withInput();
            }
        }

        // Validasi rentang tanggal tidak boleh lebih dari 30 hari
        $jumlahHari = $tanggalMulai->diffInDays($tanggalSelesai) + 1;
        if ($jumlahHari > 30) {
            return redirect()->back()
                ->withErrors(['tanggal_selesai' => 'Pengajuan izin tidak boleh lebih dari 30 hari.'])
                ->withInput();
        }

        // Cek apakah sudah ada pengajuan pada tanggal yang sama yang masih pending atau disetujui
        $existingIzin = Izin::where('karyawan_id', $karyawan->id)
            ->where(function($query) use ($tanggalMulai, $tanggalSelesai) {
                $query->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai])
                      ->orWhereBetween('tanggal_selesai', [$tanggalMulai, $tanggalSelesai])
                      ->orWhere(function($q) use ($tanggalMulai, $tanggalSelesai) {
                          $q->where('tanggal_mulai', '<=', $tanggalMulai)
                            ->where('tanggal_selesai', '>=', $tanggalSelesai);
                      });
            })
            ->whereIn('status', ['pending', 'Disetujui'])
            ->exists();

        if ($existingIzin) {
            return redirect()->back()
                ->withErrors(['tanggal_mulai' => 'Sudah ada pengajuan izin pada rentang tanggal tersebut.'])
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Upload file dengan nama yang unik
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName = time() . '_' . $karyawan->id . '_' . uniqid() . '.' . $extension;
            
            $fotoPath = $file->storeAs('dokumen-izin', $fileName, 'public');

            // Verifikasi file berhasil disimpan
            if (!Storage::disk('public')->exists($fotoPath)) {
                throw new \Exception('Gagal menyimpan file dokumen.');
            }

            // Simpan pengajuan izin (status pending)
            $izin = Izin::create([
                'karyawan_id' => $karyawan->id,
                'jenis_izin' => $request->jenis_izin,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'jumlah_hari' => $jumlahHari,
                'alasan_izin' => $request->alasan_izin,
                'status' => 'pending',
                'foto' => $fotoPath,
                'original_filename' => $originalName,
            ]);

            // Buat notifikasi untuk user
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Pengajuan Izin Terkirim',
                'message' => 'Pengajuan izin Anda untuk tanggal ' . $tanggalMulai->format('d-m-Y') . ' sampai ' . $tanggalSelesai->format('d-m-Y') . ' telah terkirim dan sedang menunggu persetujuan.',
                'type' => 'info',
                'link' => route('izin.status'),
                'is_read' => false,
            ]);
            
            // Buat notifikasi untuk semua pimpinan
            $namaPengaju = $karyawan->nama_lengkap ?? $user->name;
            PimpinanNotificationController::notifyPimpinan(
                'Pengajuan Izin Baru',
                'Pengajuan izin dari ' . $namaPengaju . ' untuk tanggal ' . $tanggalMulai->format('d-m-Y') . ' sampai ' . $tanggalSelesai->format('d-m-Y') . ' memerlukan persetujuan Anda.',
                'pending',
                route('pimpinan.pengajuan')
            );

            DB::commit();
            return redirect()->route('karyawan.dashboard')->with('success', 'Pengajuan izin berhasil dikirim!');

        } catch (\Exception $e) {
            DB::rollback();
            
            // Hapus file jika sudah terupload tapi proses gagal
            if (isset($fotoPath) && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan pengajuan izin. Silakan coba lagi.'])
                ->withInput();
        }
    }

    // Menampilkan status pengajuan izin
    public function status()
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id', $user->id)->first();

        $pengajuanIzin = Izin::where('karyawan_id', $karyawan->id)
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

        return view('karyawan.izin.status', compact('karyawan', 'pengajuanIzin', 'notifications', 'unreadCount'));
    }

    // Method untuk menampilkan dokumen yang diupload (UNTUK KARYAWAN)
    public function viewDocument(Izin $izin)
    {
        $user = Auth::user();
        
        // Pastikan user adalah pemilik izin atau pimpinan
        if (!$user->hasRole('pimpinan') && $izin->karyawan->user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        if (!$izin->foto || !Storage::disk('public')->exists($izin->foto)) {
            abort(404, 'Dokumen tidak ditemukan');
        }

        return response()->file(storage_path('app/public/' . $izin->foto));
    }

    // Method untuk download dokumen (UNTUK KARYAWAN)
    public function downloadDocument(Izin $izin)
    {
        $user = Auth::user();
        
        // Pastikan user adalah pemilik izin atau pimpinan
        if (!$user->hasRole('pimpinan') && $izin->karyawan->user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        if (!$izin->foto || !Storage::disk('public')->exists($izin->foto)) {
            abort(404, 'Dokumen tidak ditemukan');
        }

        $originalName = $izin->original_filename ?? 'dokumen_izin.pdf';
        
        return response()->download(
            storage_path('app/public/' . $izin->foto),
            $originalName
        );
    }

    // HAPUS METHOD approve() dan reject() dari controller ini
    // Karena sudah ada di PengajuanIzinController untuk pimpinan
}