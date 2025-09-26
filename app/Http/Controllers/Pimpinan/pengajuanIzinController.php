<?php

namespace App\Http\Controllers\Pimpinan;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Izin;
use App\Models\Karyawan;
use App\Models\Presensi;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;

class PengajuanIzinController extends Controller
{
    /**
     * Display a listing of all izin requests for pimpinan
     */
    public function index()
    {
        // Get all izin requests ordered by latest first
        $izinRequests = Izin::with('karyawan.user')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Get notifications for pimpinan user
        $user = Auth::user();
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        return view('pimpinan.pengajuan', compact('izinRequests', 'notifications', 'unreadCount'));
    }

    /**
     * Approve the specified izin request
     */
    public function approve($id)
    {
        DB::beginTransaction();
        try {
            $user = Auth::user();

            // PERBAIKAN: Konsisten menggunakan Spatie role check
            if (!$user->hasRole('pimpinan')) {
                return redirect()->back()->with('error', 'Hanya pimpinan yang dapat menyetujui pengajuan izin.');
            }

            // Find izin request
            $izin = Izin::with('karyawan')->findOrFail($id);

            // Check if request is still pending
            if ($izin->status !== 'pending') {
                return redirect()->back()->with('error', 'Pengajuan izin sudah diproses sebelumnya.');
            }

            // Update izin status to approved
            $izin->update([
                'status' => 'Disetujui',
                'approved_by' => $user->id,
                'approved_at' => now(),
            ]);

            // Create attendance records for approved izin days
            $karyawan = $izin->karyawan;
            $tanggalMulai = Carbon::parse($izin->tanggal_mulai);
            $tanggalSelesai = Carbon::parse($izin->tanggal_selesai);

            // Loop through each day of the izin period
            for ($date = $tanggalMulai->copy(); $date->lte($tanggalSelesai); $date->addDay()) {
                // Skip weekends (optional - remove if company works on weekends)
                if ($date->isWeekend()) {
                    continue;
                }

                // Check if attendance record already exists for this date
                $existingPresensi = Presensi::where('karyawan_id', $karyawan->id)
                    ->where('tanggal', $date->format('Y-m-d'))
                    ->first();

                if (!$existingPresensi) {
                    // Determine attendance status based on izin type
                    $statusPresensi = match($izin->jenis_izin) {
                        'sakit' => 'sakit',
                        'izin setengah hari' => 'izin',
                        default => 'izin'
                    };
                    
                    Presensi::create([
                        'karyawan_id' => $karyawan->id,
                        'tanggal' => $date->format('Y-m-d'),
                        'status' => $statusPresensi,
                        'keterangan' => $izin->alasan_izin . ' (' . ucfirst($izin->jenis_izin) . ')',
                        'jam_masuk' => null,
                        'jam_keluar' => null,
                    ]);
                }
            }
            
            // Create notification for employee
            Notification::create([
                'user_id' => $karyawan->user_id,
                'title' => 'Pengajuan Izin Disetujui',
                'message' => 'Pengajuan izin Anda (' . ucfirst($izin->jenis_izin) . ') untuk tanggal ' . 
                            $tanggalMulai->format('d-m-Y') . ' sampai ' . $tanggalSelesai->format('d-m-Y') . 
                            ' telah disetujui oleh pimpinan.',
                'type' => 'success',
                'link' => route('izin.status'),
                'is_read' => false,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Pengajuan izin berhasil disetujui!');
            
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error approving izin: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyetujui izin: ' . $e->getMessage());
        }
    }

    /**
     * Reject the specified izin request
     */
    public function reject($id)
    {
        DB::beginTransaction();
        try {
            $user = Auth::user();

            // PERBAIKAN: Konsisten menggunakan Spatie role check
            if (!$user->hasRole('pimpinan')) {
                return redirect()->back()->with('error', 'Hanya pimpinan yang dapat menolak pengajuan izin.');
            }

            // Find izin request
            $izin = Izin::with('karyawan')->findOrFail($id);

            // Check if request is still pending
            if ($izin->status !== 'pending') {
                return redirect()->back()->with('error', 'Pengajuan izin sudah diproses sebelumnya.');
            }

            // Update izin status to rejected
            $izin->update([
                'status' => 'Ditolak',
                'approved_by' => $user->id,
                'rejected_at' => now(),
            ]);
            
            // Create notification for employee
            $karyawan = $izin->karyawan;
            $tanggalMulai = Carbon::parse($izin->tanggal_mulai);
            $tanggalSelesai = Carbon::parse($izin->tanggal_selesai);
            
            Notification::create([
                'user_id' => $karyawan->user_id,
                'title' => 'Pengajuan Izin Ditolak',
                'message' => 'Pengajuan izin Anda (' . ucfirst($izin->jenis_izin) . ') untuk tanggal ' . 
                            $tanggalMulai->format('d-m-Y') . ' sampai ' . $tanggalSelesai->format('d-m-Y') . 
                            ' telah ditolak oleh pimpinan.',
                'type' => 'error',
                'link' => route('izin.status'),
                'is_read' => false,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Pengajuan izin berhasil ditolak.');
            
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error rejecting izin: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menolak izin: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified izin request details
     */
    public function show($id)
    {
        $user = Auth::user();
        
        // Check if user is pimpinan
        if (!$user->hasRole('pimpinan')) {
            abort(403, 'Unauthorized access');
        }

        $izin = Izin::with('karyawan.user')->findOrFail($id);
        
        // Get notifications for pimpinan user
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return view('pimpinan.izin.detail', compact('izin', 'notifications', 'unreadCount'));
    }

    /**
     * View uploaded document for izin request
     */
    public function viewDocument($id)
    {
        $user = Auth::user();
        
        // Check if user is pimpinan
        if (!$user->hasRole('pimpinan')) {
            abort(403, 'Unauthorized access');
        }

        $izin = Izin::findOrFail($id);

        if (!$izin->foto || !Storage::disk('public')->exists($izin->foto)) {
            abort(404, 'Dokumen tidak ditemukan');
        }

        return response()->file(storage_path('app/public/' . $izin->foto));
    }

    /**
     * Download document for izin request
     */
    public function downloadDocument($id)
    {
        $user = Auth::user();
        
        // Check if user is pimpinan
        if (!$user->hasRole('pimpinan')) {
            abort(403, 'Unauthorized access');
        }

        $izin = Izin::with('karyawan')->findOrFail($id);

        if (!$izin->foto || !Storage::disk('public')->exists($izin->foto)) {
            abort(404, 'Dokumen tidak ditemukan');
        }

        // Generate filename with employee name and izin type
        $karyawanNama = $izin->karyawan->nama_lengkap ?? $izin->karyawan->nama ?? 'Karyawan';
        $extension = pathinfo($izin->foto, PATHINFO_EXTENSION);
        $filename = 'Dokumen_Izin_' . str_replace(' ', '_', $karyawanNama) . '_' . 
                   ucfirst($izin->jenis_izin) . '_' . 
                   Carbon::parse($izin->tanggal_mulai)->format('d-m-Y') . '.' . $extension;
        
        return response()->download(
            storage_path('app/public/' . $izin->foto),
            $filename
        );
    }

    /**
     * Get statistics for izin requests
     */
    public function getStatistics()
    {
        $user = Auth::user();
        
        if (!$user->hasRole('pimpinan')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $today = Carbon::now();
        $thisMonth = $today->month;
        $thisYear = $today->year;

        $stats = [
            'pending_count' => Izin::where('status', 'pending')->count(),
            'approved_today' => Izin::where('status', 'Disetujui')
                ->whereDate('approved_at', $today->format('Y-m-d'))
                ->count(),
            'rejected_today' => Izin::where('status', 'Ditolak')
                ->whereDate('rejected_at', $today->format('Y-m-d'))
                ->count(),
            'this_month_total' => Izin::whereMonth('created_at', $thisMonth)
                ->whereYear('created_at', $thisYear)
                ->count(),
            'this_month_approved' => Izin::where('status', 'Disetujui')
                ->whereMonth('approved_at', $thisMonth)
                ->whereYear('approved_at', $thisYear)
                ->count(),
            'this_month_rejected' => Izin::where('status', 'Ditolak')
                ->whereMonth('rejected_at', $thisMonth)
                ->whereYear('rejected_at', $thisYear)
                ->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Bulk approve multiple izin requests
     */
    public function bulkApprove(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->hasRole('pimpinan')) {
            return redirect()->back()->with('error', 'Unauthorized access');
        }

        $request->validate([
            'izin_ids' => 'required|array',
            'izin_ids.*' => 'exists:izins,id'
        ]);

        DB::beginTransaction();
        try {
            $approvedCount = 0;
            
            foreach ($request->izin_ids as $izinId) {
                $izin = Izin::with('karyawan')->find($izinId);
                
                if ($izin && $izin->status === 'pending') {
                    // Update izin status
                    $izin->update([
                        'status' => 'Disetujui',
                        'approved_by' => $user->id,
                        'approved_at' => now(),
                    ]);

                    // Create attendance records
                    $this->createAttendanceRecords($izin);
                    
                    // Create notification for employee
                    $this->createApprovalNotification($izin);
                    
                    $approvedCount++;
                }
            }

            DB::commit();
            return redirect()->back()->with('success', "Berhasil menyetujui {$approvedCount} pengajuan izin.");
            
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error bulk approving izin: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses persetujuan massal.');
        }
    }

    /**
     * Helper method to create attendance records for approved izin
     */
    private function createAttendanceRecords($izin)
    {
        $karyawan = $izin->karyawan;
        $tanggalMulai = Carbon::parse($izin->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($izin->tanggal_selesai);

        for ($date = $tanggalMulai->copy(); $date->lte($tanggalSelesai); $date->addDay()) {
            if ($date->isWeekend()) {
                continue;
            }

            $existingPresensi = Presensi::where('karyawan_id', $karyawan->id)
                ->where('tanggal', $date->format('Y-m-d'))
                ->first();

            if (!$existingPresensi) {
                $statusPresensi = match($izin->jenis_izin) {
                    'sakit' => 'sakit',
                    'izin setengah hari' => 'izin',
                    default => 'izin'
                };
                
                Presensi::create([
                    'karyawan_id' => $karyawan->id,
                    'tanggal' => $date->format('Y-m-d'),
                    'status' => $statusPresensi,
                    'keterangan' => $izin->alasan_izin . ' (' . ucfirst($izin->jenis_izin) . ')',
                    'jam_masuk' => null,
                    'jam_keluar' => null,
                ]);
            }
        }
    }

    /**
     * Helper method to create approval notification
     */
    private function createApprovalNotification($izin)
    {
        $tanggalMulai = Carbon::parse($izin->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($izin->tanggal_selesai);
        
        Notification::create([
            'user_id' => $izin->karyawan->user_id,
            'title' => 'Pengajuan Izin Disetujui',
            'message' => 'Pengajuan izin Anda (' . ucfirst($izin->jenis_izin) . ') untuk tanggal ' . 
                        $tanggalMulai->format('d-m-Y') . ' sampai ' . $tanggalSelesai->format('d-m-Y') . 
                        ' telah disetujui oleh pimpinan.',
            'type' => 'success',
            'link' => route('izin.status'),
            'is_read' => false,
        ]);
    }
}