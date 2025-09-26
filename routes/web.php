<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\IzinStatusController; // UPDATED: Ganti dari CutiStatusController
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\PulangawalController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\HRController;
use App\Http\Controllers\HR\SettingKantorController;
use App\Http\Controllers\Pimpinan\CutiController as PimpinanCutiController;
use App\Http\Controllers\Pimpinan\DashboardController as PimpinanDashboardController;
use App\Http\Controllers\Pimpinan\PengajuanIzinController; // TAMBAHAN BARU
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Pimpinan\NotificationController as PimpinanNotificationController;

/*
|--------------------------------------------------------------------------|
| Login & Logout Override                                                   |
|--------------------------------------------------------------------------|
*/
Route::get('login', [AuthenticatedSessionController::class, 'create'])
     ->middleware('guest')
     ->name('login');

Route::post('login', [AuthenticatedSessionController::class, 'store'])
     ->middleware('guest');

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
     ->middleware('auth')
     ->name('logout');

/*
|--------------------------------------------------------------------------|
| Root Redirect Berdasarkan Role                                           |
|--------------------------------------------------------------------------|
*/
Route::get('/', function () {
    // Pastikan user sudah login
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    // Redirect berdasarkan role menggunakan Spatie
    if ($user->hasRole('hr')) {
        return redirect()->route('hr.dashboard');
    }
    if ($user->hasRole('karyawan')) {
        return redirect()->route('karyawan.dashboard');
    }
    if ($user->hasRole('pimpinan')) {
        return redirect()->route('pimpinan.dashboard');
    }

    // Jika role tidak dikenali, logout dan redirect ke login
    Auth::logout();
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------|
| Protected Routes (auth)                                                  |
|--------------------------------------------------------------------------|
*/
Route::middleware('auth')->group(function () {
    // === HR ===
    Route::get('/hr/dashboard', fn() => view('hr.dashboard'))->name('hr.dashboard');
    Route::get('/karyawan/tambah', [KaryawanController::class, 'tambah'])
         ->name('hr.tambah');
    Route::post('/karyawan/store', [KaryawanController::class, 'store'])
         ->name('karyawan.store');
    Route::get('/kelola-karyawan', [HrController::class, 'index'])->name('hr.karyawan'); // Menampilkan semua karyawan
    Route::get('/karyawan/{id}/edit', [HrController::class, 'edit'])->name('hr.karyawan.edit'); // Halaman edit
    Route::put('/hr/karyawan/{id}', [KaryawanController::class, 'update'])->name('hr.karyawan.update'); // Proses update
    Route::delete('/karyawan/{id}', [HrController::class, 'destroy'])->name('hr.karyawan.destroy'); // Hapus karyawan
    Route::post('/hr/tambah-hari-libur', [SettingKantorController::class, 'tambahHariLibur'])->name('hr.tambah-hari-libur');
    Route::delete('/hr/hapus-hari-libur/{id}', [SettingKantorController::class, 'hapusHariLibur'])->name('hr.hapus-hari-libur');

    // Rute baru untuk daftar hadir
    Route::get('/hr/daftarhadir', [HrController::class, 'daftarHadir'])->name('daftar.hadir');
    Route::get('/hr/detailkehadiran/{id}', [HrController::class, 'detailKehadiran'])->name('karyawan.hadir.detail');
    // Route untuk ekspor daftar hadir
    Route::get('/hr/daftarhadir/export/excel', [HrController::class, 'exportExcel'])->name('daftar.hadir.export.excel');
    Route::get('/hr/daftarhadir/export/pdf', [HrController::class, 'exportPdf'])->name('daftar.hadir.export.pdf');
    // Untuk mengecek status alpha secara manual (bisa dijadikan webhook)
    Route::get('/alpha-check', [App\Http\Controllers\AlphaCheckerController::class, 'checkAlphaStatus'])
        ->middleware('throttle:10,1') // Batasi 10 request per menit
        ->name('alpha.check');

    // === Karyawan ===
    Route::get('/karyawan/dashboard', [KaryawanController::class, 'dashboard'])
         ->name('karyawan.dashboard');
    Route::get('/karyawan/hadir', [KaryawanController::class, 'hadir'])
         ->name('karyawan.hadir');

    // === Pimpinan ===
    Route::get('/pimpinan/dashboard', [PimpinanDashboardController::class, 'index'])->name('pimpinan.dashboard');
    
    // PERBAIKAN: Route pengajuan IZIN (bukan cuti)
    Route::get('/pimpinan/pengajuan', [PengajuanIzinController::class, 'index'])->name('pimpinan.pengajuan');
    
    // TAMBAHAN BARU: Route untuk pengajuan IZIN
    Route::prefix('pimpinan/izin')->name('pimpinan.izin.')->group(function () {
        // Approve izin
        Route::get('/{id}/approve', [PengajuanIzinController::class, 'approve'])->name('approve');
        
        // Reject izin  
        Route::get('/{id}/reject', [PengajuanIzinController::class, 'reject'])->name('reject');
        
        // Detail izin
        Route::get('/{id}/detail', [PengajuanIzinController::class, 'show'])->name('show');
        
        // View document (untuk modal preview)
        Route::get('/{id}/document', [PengajuanIzinController::class, 'viewDocument'])->name('document');
        
        // Download document
        Route::get('/{id}/download', [PengajuanIzinController::class, 'downloadDocument'])->name('download');
        
        // Bulk approve (opsional untuk fitur masa depan)
        Route::post('/bulk-approve', [PengajuanIzinController::class, 'bulkApprove'])->name('bulk.approve');
        
        // Get statistics (opsional untuk AJAX dashboard)
        Route::get('/statistics', [PengajuanIzinController::class, 'getStatistics'])->name('statistics');
    });
    
    // Pimpinan Daftar Hadir Routes
    Route::get('/pimpinan/daftarhadir', [PimpinanDashboardController::class, 'laporanPresensi'])->name('pimpinan.daftarhadir');
    Route::get('/pimpinan/hadir', [PimpinanDashboardController::class, 'laporanPresensi'])->name('pimpinan.hadir');
    Route::get('/pimpinan/hadir/detail/{id}', [PimpinanDashboardController::class, 'detailKehadiran'])->name('pimpinan.kehadiran.detail');

    // === Rute untuk pengajuan izin (KARYAWAN) ===
    Route::prefix('izin')->name('izin.')->group(function () {
        // Form pengajuan izin
        Route::get('/create', [IzinController::class, 'create'])->name('create');
        
        // Store izin
        Route::post('/store', [IzinController::class, 'store'])->name('store');
        
        // Status izin - UPDATED: Menggunakan IzinStatusController
        Route::get('/status', [IzinStatusController::class, 'status'])->name('status');
        
        // Cancel izin - ADDED: Fungsi untuk membatalkan izin
        Route::post('/{izin}/cancel', [IzinStatusController::class, 'cancel'])->name('cancel');
        
        // Document handling
        Route::get('/{izin}/document', [IzinController::class, 'viewDocument'])->name('document');
        Route::get('/{izin}/download', [IzinController::class, 'downloadDocument'])->name('download');
    });

    // === Rute untuk pengajuan pulang awal ===
    Route::prefix('pulangawal')->name('pulangawal.')->group(function () {
        // Form pengajuan pulang awal
        Route::get('/create', [PulangawalController::class, 'create'])->name('create');
        
        // Store pulang awal
        Route::post('/store', [PulangawalController::class, 'store'])->name('store');
        
        // Status pulang awal
        Route::get('/status', [PulangawalController::class, 'status'])->name('status');
        
        // UPDATED: Approve pulang awal menggunakan parameter {izin} bukan {cuti}
        Route::post('/approve/{izin}', [PulangawalController::class, 'approve'])->name('approve');
        
        // UPDATED: Reject pulang awal menggunakan parameter {izin} bukan {cuti}
        Route::post('/reject/{izin}', [PulangawalController::class, 'reject'])->name('reject');
    });

    // === Absensi ===
    Route::post('/absensi/store', [AbsensiController::class, 'store'])
         ->name('absensi.store');
    Route::get('/karyawan/presensi/riwayat', [AbsensiController::class, 'riwayat'])->name('presensi.riwayat');
    Route::get('/karyawan/foto', [AbsensiController::class, 'getFotoKaryawan'])->name('karyawan.foto');

    // === Setting Kantor ===
    Route::get('/hr/setting-kantor', [SettingKantorController::class, 'index'])
         ->name('hr.setting-kantor');
    Route::put('/hr/setting-kantor', [SettingKantorController::class, 'update'])
         ->name('hr.setting-kantor.update');
    
    // === Profile ===
    Route::get('/profile', [ProfileController::class, 'show'])
         ->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])
         ->name('profile.update');

    // === Notifikasi ===
    Route::get('/notification/{id}/read', [NotificationController::class, 'markAsRead'])
         ->name('notification.read');
    Route::post('/notification/read-all', [NotificationController::class, 'markAllAsRead'])
         ->name('notification.read.all');
    Route::get('/notification/pimpinan/{id}/read', [PimpinanNotificationController::class, 'markAsRead'])
         ->name('notification.pimpinan.read');
    Route::get('/notification/pimpinan/read-all', [PimpinanNotificationController::class, 'markAllAsRead'])
         ->name('notification.pimpinan.read.all');
    Route::get('/notification/pimpinan/get', [PimpinanNotificationController::class, 'getNotifications'])
         ->name('notification.pimpinan.get');
});