<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Jabatan;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use App\Models\Presensi;
use App\Models\SettingKantor;
use App\Models\Cuti;
use App\Models\HariLibur;
use Illuminate\Support\Facades\Mail; // Tambahkan ini
use App\Mail\KaryawanAkunDibuat; // Tambahkan ini
use Illuminate\Support\Facades\Log; // Tambahkan ini

class KaryawanController extends Controller
{
    /**
     * Dashboard karyawan
     */
    public function dashboard()
    {
        $user = Auth::user();
        $today = Carbon::now()->format('Y-m-d');
        
        // Ambil data karyawan
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        
        if (!$karyawan) {
            return redirect()->route('login')->with('error', 'Data karyawan tidak ditemukan');
        }
        
        // Ambil data presensi hari ini
        $presensi = Presensi::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();
        
        /* // Cek status cuti/izin yang disetujui
        $cuti = Cuti::where('karyawan_id', $karyawan->id)
            ->where('status', 'disetujui') // Sesuai dengan status di database Anda
            ->where('tanggal_mulai', '<=', $today)
            ->where('tanggal_selesai', '>=', $today)
            ->first(); */
        
        // Cek apakah hari ini adalah hari Minggu
        $isSunday = Carbon::now()->isDayOfWeek(Carbon::SUNDAY);
        
        // Cek apakah hari ini adalah hari libur nasional
        $hariLibur = HariLibur::where('tanggal', $today)->first();
        
        $statusMasuk = $presensi && $presensi->jam_masuk ? Carbon::parse($presensi->jam_masuk)->format('H:i:s') : null;
        $statusKeluar = $presensi && $presensi->jam_keluar ? Carbon::parse($presensi->jam_keluar)->format('H:i:s') : null;
        
        // Ambil setting kantor
        $settingKantor = SettingKantor::first();
        
        // Buat variabel untuk mengontrol tombol absensi
        $disableMasuk = false;
        $disableKeluar = true;
        $infoMessage = null;
        $isHoliday = false;
        $holidayMessage = '';
        
        // Jika hari Minggu
        if ($isSunday) {
            $disableMasuk = true;
            $disableKeluar = true;
            $isHoliday = true;
            $holidayMessage = 'Hari ini adalah hari Minggu (libur).';
        }
        // Jika hari libur nasional
        elseif ($hariLibur) {
            $disableMasuk = true;
            $disableKeluar = true;
            $isHoliday = true;
            $holidayMessage = 'Hari ini adalah hari libur: ' . $hariLibur->keterangan;
        }
        // Jika presensi sudah berstatus libur
        elseif ($presensi && $presensi->status === 'libur') {
            $disableMasuk = true;
            $disableKeluar = true;
            $isHoliday = true;
            $holidayMessage = $presensi->keterangan ?? 'Hari ini adalah hari libur.';
        }
        // Jika sedang cuti/izin yang disetujui
       /*  elseif ($cuti) {
            $disableMasuk = true;
            $disableKeluar = true;
            $infoMessage = 'Anda sedang dalam masa cuti/izin dari ' . Carbon::parse($cuti->tanggal_mulai)->format('d-m-Y') . ' sampai ' . Carbon::parse($cuti->tanggal_selesai)->format('d-m-Y');
        }  */
        // Jika memiliki status alpha
        elseif ($presensi && $presensi->status === 'alpha') {
            $disableMasuk = true;
            $disableKeluar = true;
            $infoMessage = 'Anda memiliki status alpha pada hari ini dan tidak dapat melakukan absensi';
        }
        // Jika sudah absen masuk
        elseif ($statusMasuk) {
            $disableMasuk = true;
            $disableKeluar = false;
            
            // Jika sudah absen keluar
            if ($statusKeluar) {
                $disableKeluar = true;
            }
        }
        
        // Ambil notifikasi terbaru dan hitung jumlah yang belum dibaca
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        return view('karyawan.dashboard', compact(
            'statusMasuk', 
            'statusKeluar', 
            'settingKantor', 
            'karyawan',
            'disableMasuk',
            'disableKeluar',
            'infoMessage',
            'notifications',
            'unreadCount',
            'isHoliday',
            'holidayMessage'
        ));
    }

    /**
     * Halaman daftar hadir karyawan
     */
    public function hadir()
    {
        return view('karyawan.hadir');
    }

    /**
     * Halaman pengajuan cuti
     */
    /* public function cuti()
    {
        return view('karyawan.cuti');
    } */

    /**
     * Tampilkan daftar karyawan (untuk HR)
     */
    public function index()
    {
        $karyawans = Karyawan::with('jabatan', 'user')->get();
        return view('hr.karyawan.index', compact('karyawans'));
    }

    /**
     * Menampilkan form tambah karyawan (untuk HR)
     */
    public function tambah()
    {
        $jabatans = Jabatan::all();
        return view('hr.tambah', compact('jabatans'));
    }

    /**
     * Menyimpan data karyawan baru (untuk HR)
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nik' => 'required|unique:karyawans,nik',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jabatan_id' => 'required|exists:jabatans,id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:karyawan,hr,pimpinan',
            /* 'jatah_cuti' => 'required|integer|min:0|max:12', */
        ]);

        DB::beginTransaction();

        try {
            // Simpan password asli untuk email (sebelum di-hash)
            $passwordAsli = $request->password;
            
            // Buat user account untuk login
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Assign role menggunakan Spatie Permission
            $user->assignRole($request->role);

            // Simpan foto jika ada
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $fotoName = time() . '_' . $foto->getClientOriginalName();

                // Resize foto dengan Intervention Image
                $image = Image::make($foto)->resize(300, null, function ($constraint) {
                    $constraint->aspectRatio();
                });

                // Simpan foto di storage
                $fotoPath = 'fotos/' . $fotoName;
                Storage::disk('public')->put($fotoPath, $image->encode());
            }

            // Ambil data jabatan untuk email
            $jabatan = Jabatan::find($request->jabatan_id);

            // Simpan data karyawan
            $karyawan = Karyawan::create([
                'user_id' => $user->id,
                'nik' => $request->nik,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'tanggal_masuk' => $request->tanggal_masuk,
                'foto' => $fotoPath,
                'jabatan_id' => $request->jabatan_id,
                /* 'jatah_cuti' => $request->jatah_cuti, */
            ]);

            // Kirim email notifikasi ke karyawan baru
            $emailStatus = '';
            try {
                Mail::to($request->email)->send(new KaryawanAkunDibuat(
                    $request->nama,
                    $request->email,
                    $passwordAsli,
                    $jabatan->nama_jabatan,
                    $request->nik,
                    $request->tanggal_masuk
                ));
                
                $emailStatus = ' Email notifikasi berhasil dikirim ke ' . $request->email . '.';
                
                // Log untuk development
                Log::info('Email berhasil dikirim ke karyawan baru', [
                    'email' => $request->email,
                    'nama' => $request->nama,
                    'nik' => $request->nik
                ]);
                
            } catch (\Exception $emailError) {
                // Log error email tapi jangan gagalkan proses
                Log::error('Gagal mengirim email ke karyawan baru', [
                    'email' => $request->email,
                    'error' => $emailError->getMessage()
                ]);
                
                $emailStatus = ' Namun, email notifikasi gagal dikirim. Silakan informasikan secara manual kepada karyawan.';
            }

            DB::commit();
            
            return redirect()->route('hr.dashboard')->with('success', 
                'Karyawan berhasil ditambahkan!' . $emailStatus
            );
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saat menambahkan karyawan', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Menampilkan form edit karyawan (untuk HR)
     */
    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $user = User::findOrFail($karyawan->user_id);
        $jabatans = Jabatan::all();

        return view('hr.edit-karyawan', compact('karyawan', 'user', 'jabatans'));
    }

    /**
     * Update data karyawan (untuk HR)
     */
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        // Validasi input
        $request->validate([
            'nik' => 'required|unique:karyawans,nik,' . $id,
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jabatan_id' => 'required|exists:jabatans,id',
            'email' => 'required|email|unique:users,email,' . $karyawan->user_id,
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'nullable|in:karyawan,hr,pimpinan',
            /* 'jatah_cuti' => 'required|integer|min:0|max:12', */
        ]);

        DB::beginTransaction();

        try {
            $user = User::findOrFail($karyawan->user_id);
            $user->name = $request->nama;
            $user->email = $request->email;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            // Update role jika ada perubahan
            if ($request->has('role')) {
                $user->syncRoles([$request->role]);
            }

            $user->save();

            // Update foto jika ada
            if ($request->hasFile('foto')) {
                if ($karyawan->foto) {
                    Storage::disk('public')->delete($karyawan->foto);
                }

                $foto = $request->file('foto');
                $fotoName = time() . '_' . $foto->getClientOriginalName();

                // Resize foto
                $image = Image::make($foto)->resize(300, null, function ($constraint) {
                    $constraint->aspectRatio();
                });

                $fotoPath = 'fotos/' . $fotoName;
                Storage::disk('public')->put($fotoPath, $image->encode());
                $karyawan->foto = $fotoPath;
            }

            $karyawan->nik = $request->nik;
            $karyawan->nama = $request->nama;
            $karyawan->alamat = $request->alamat;
            $karyawan->no_hp = $request->no_hp;
            $karyawan->tanggal_masuk = $request->tanggal_masuk;
            $karyawan->jabatan_id = $request->jabatan_id;
            /* $karyawan->jatah_cuti = $request->jatah_cuti; */
            
            $karyawan->save();

            DB::commit();
            return redirect()->route('hr.karyawan')->with('success', 'Data karyawan berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Hapus karyawan (untuk HR)
     */
    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);

        if ($karyawan->foto) {
            Storage::disk('public')->delete($karyawan->foto);
        }

        if ($karyawan->user) {
            $karyawan->user->delete();
        }

        $karyawan->delete();

        return redirect()->route('hr.karyawan')->with('success', 'Karyawan berhasil dihapus!');
    }
}