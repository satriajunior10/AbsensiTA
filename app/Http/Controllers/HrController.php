<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Presensi;
use App\Models\Izin; // Ganti dari Cuti ke Izin
use App\Models\HariLibur;
use App\Models\SettingKantor; // TAMBAHAN untuk verifikasi lokasi
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DaftarHadirExport;

class HrController extends Controller
{
    // Menampilkan semua data karyawan
    public function index()
    {
        $karyawans = Karyawan::with('jabatan')->get(); // ambil data karyawan beserta relasi jabatan
        return view('hr.kelola-karyawan', compact('karyawans'));
    }

    // Menampilkan form untuk edit data karyawan
    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id); // ambil data berdasarkan ID
        return view('hr.edit-karyawan', compact('karyawan'));
    }

    // Update data karyawan
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id); // ambil data berdasarkan ID
        $karyawan->update($request->all()); // update data dengan input request

        return redirect()->route('hr.karyawan')->with('success', 'Data berhasil diperbarui.');
    }

    // Hapus data karyawan
    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id); // ambil data berdasarkan ID
        $karyawan->delete(); // hapus data karyawan

        return redirect()->route('hr.karyawan')->with('success', 'Data berhasil dihapus.');
    }

    // === TAMBAHAN METHOD UNTUK DAFTAR HADIR ===

    // Menampilkan daftar hadir karyawan
    public function daftarHadir(Request $request)
    {
        // Perbaikan: Konversi nilai ke integer untuk memastikan komparasi yang benar
        $bulan = (int)$request->input('bulan', Carbon::now()->month);
        $tahun = (int)$request->input('tahun', Carbon::now()->year);
        
        // Generate data daftar hadir
        $data = $this->generateDaftarHadirData($bulan, $tahun);
        
        // Tambahkan tahunList yang tidak ada di generateDaftarHadirData
        $tahunList = [];
        $tahunSekarang = Carbon::now()->year;
        for ($i = $tahunSekarang - 4; $i <= $tahunSekarang; $i++) {
            $tahunList[$i] = $i;
        }
        $data['tahunList'] = $tahunList;
        
        return view('hr.daftarhadir', $data);
    }
    
    // Menampilkan detail kehadiran karyawan DENGAN VERIFIKASI LOKASI
    public function detailKehadiran(Request $request, $id)
    {
        // Konversi ke integer untuk memastikan komparasi yang benar
        $bulan = (int)$request->input('bulan', Carbon::now()->month);
        $tahun = (int)$request->input('tahun', Carbon::now()->year);
        
        // Cari karyawan
        $karyawan = Karyawan::findOrFail($id);
        
        // Ambil presensi karyawan untuk bulan dan tahun yang dipilih dengan paginasi
        $presensi = Presensi::where('karyawan_id', $karyawan->id)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal', 'desc')
            ->paginate(10); // Paginasi 10 item per halaman
        
        // Pertahankan parameter filter di URL paginasi
        $presensi->appends(['bulan' => $bulan, 'tahun' => $tahun]);
        
        // ===== TAMBAHAN: VERIFIKASI LOKASI =====
        $settingKantor = SettingKantor::first();
        if ($settingKantor) {
            foreach ($presensi as $p) {
                // Verifikasi lokasi masuk
                if ($p->latitude_masuk && $p->longitude_masuk) {
                    $jarakMasuk = $this->hitungJarak(
                        $p->latitude_masuk, 
                        $p->longitude_masuk, 
                        $settingKantor->latitude, 
                        $settingKantor->longitude
                    );
                    $p->verifikasi_lokasi_masuk = $jarakMasuk <= $settingKantor->radius_absensi;
                    $p->jarak_masuk = round($jarakMasuk);
                } else {
                    $p->verifikasi_lokasi_masuk = null;
                    $p->jarak_masuk = null;
                }
                
                // Verifikasi lokasi keluar
                if ($p->latitude_keluar && $p->longitude_keluar) {
                    $jarakKeluar = $this->hitungJarak(
                        $p->latitude_keluar, 
                        $p->longitude_keluar, 
                        $settingKantor->latitude, 
                        $settingKantor->longitude
                    );
                    $p->verifikasi_lokasi_keluar = $jarakKeluar <= $settingKantor->radius_absensi;
                    $p->jarak_keluar = round($jarakKeluar);
                } else {
                    $p->verifikasi_lokasi_keluar = null;
                    $p->jarak_keluar = null;
                }
            }
        }
        // ===== AKHIR TAMBAHAN VERIFIKASI LOKASI =====
        
        // Ambil data izin karyawan yang disetujui saja dengan paginasi
        $izinPagination = Izin::where('karyawan_id', $karyawan->id)
            ->where('status', 'disetujui') // Hanya mengambil yang disetujui
            ->where(function($query) use ($bulan, $tahun) {
                // Izin yang dimulai atau berakhir pada bulan yang dipilih
                $query->whereYear('tanggal_mulai', $tahun)
                      ->whereMonth('tanggal_mulai', $bulan)
                      ->orWhere(function($q) use ($bulan, $tahun) {
                          $q->whereYear('tanggal_selesai', $tahun)
                            ->whereMonth('tanggal_selesai', $bulan);
                      });
            })
            ->paginate(5); // Paginasi 5 item per halaman
        
        // Pertahankan parameter filter di URL paginasi
        $izinPagination->appends(['bulan' => $bulan, 'tahun' => $tahun]);
        
        // Untuk kompatibilitas dengan kode yang ada, kita tetap membuat variabel $izin
        $izin = Izin::where('karyawan_id', $karyawan->id)
            ->where('status', 'disetujui') // Hanya mengambil yang disetujui
            ->where(function($query) use ($bulan, $tahun) {
                // Izin yang dimulai atau berakhir pada bulan yang dipilih
                $query->whereYear('tanggal_mulai', $tahun)
                      ->whereMonth('tanggal_mulai', $bulan)
                      ->orWhere(function($q) use ($bulan, $tahun) {
                          $q->whereYear('tanggal_selesai', $tahun)
                            ->whereMonth('tanggal_selesai', $bulan);
                      });
            })
            ->get();
        
        // Ambil data hari libur nasional
        $hariLiburNasional = HariLibur::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->get();
        
        // Hitung jumlah hari Minggu dalam bulan tersebut
        $awalBulan = Carbon::createFromDate($tahun, $bulan, 1);
        $akhirBulan = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();
        
        $hariMinggu = [];
        $period = CarbonPeriod::create($awalBulan, $akhirBulan);
        
        foreach ($period as $date) {
            if ($date->dayOfWeek === Carbon::SUNDAY) {
                $hariMinggu[] = $date->format('Y-m-d');
            }
        }
        
        // Membuat data untuk dropdown bulan
        $bulanList = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        
        // Membuat data untuk dropdown tahun (5 tahun terakhir)
        $tahunList = [];
        $tahunSekarang = Carbon::now()->year;
        for ($i = $tahunSekarang - 4; $i <= $tahunSekarang; $i++) {
            $tahunList[$i] = $i;
        }
        
        return view('hr.detailkehadiran', compact(
            'karyawan', 
            'presensi', 
            'izin',  // Ganti dari 'cuti' ke 'izin'
            'izinPagination',  // Ganti dari 'cutiPagination' ke 'izinPagination'
            'bulan', 
            'tahun', 
            'bulanList', 
            'tahunList',
            'hariLiburNasional',
            'hariMinggu'
        ));
    }
    
    /**
     * Calculate distance between two coordinates
     * TAMBAHAN METHOD untuk verifikasi lokasi
     * 
     * @param float $lat1 First latitude
     * @param float $lon1 First longitude
     * @param float $lat2 Second latitude
     * @param float $lon2 Second longitude
     * @return float Distance in meters
     */
    protected function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + 
                cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        
        // Convert miles to meters
        return $miles * 1609.344;
    }
    
    /**
     * Ekspor data daftar hadir ke Excel
     */
    public function exportExcel(Request $request)
    {
        // Default ke bulan dan tahun saat ini jika tidak ada filter
        $bulan = (int)$request->input('bulan', Carbon::now()->month);
        $tahun = (int)$request->input('tahun', Carbon::now()->year);
        
        // Generate data yang sama seperti di method daftarHadir
        $data = $this->generateDaftarHadirData($bulan, $tahun);
        
        // Nama file yang akan didownload
        $fileName = 'Daftar_Hadir_' . $data['bulanList'][$bulan] . '_' . $tahun . '.xlsx';
        
        return Excel::download(new DaftarHadirExport($data), $fileName);
    }

    /**
     * Ekspor data daftar hadir ke PDF
     */
    public function exportPdf(Request $request)
    {
        // Default ke bulan dan tahun saat ini jika tidak ada filter
        $bulan = (int)$request->input('bulan', Carbon::now()->month);
        $tahun = (int)$request->input('tahun', Carbon::now()->year);
        
        // Generate data yang sama seperti di method daftarHadir
        $data = $this->generateDaftarHadirData($bulan, $tahun);
        
        // Nama file PDF
        $fileName = 'Daftar_Hadir_' . $data['bulanList'][$bulan] . '_' . $tahun . '.pdf';
        
        $pdf = PDF::loadView('exports.daftar-hadir-pdf', $data);
        return $pdf->download($fileName);
    }

    /**
     * Helper method untuk menghasilkan data daftar hadir
     */
    private function generateDaftarHadirData($bulan, $tahun)
    {
        // Ambil daftar karyawan
        $karyawan = Karyawan::all();
        
        // Ambil data hari libur nasional untuk bulan dan tahun yang dipilih
        $hariLiburNasional = HariLibur::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->count();
        
        // Hitung jumlah hari Minggu dalam bulan tersebut
        $awalBulan = Carbon::createFromDate($tahun, $bulan, 1);
        $akhirBulan = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();
        
        $jumlahHariMinggu = 0;
        $period = CarbonPeriod::create($awalBulan, $akhirBulan);
        
        foreach ($period as $date) {
            if ($date->dayOfWeek === Carbon::SUNDAY) {
                $jumlahHariMinggu++;
            }
        }
        
        // Total hari libur = libur nasional + hari Minggu
        $totalHariLibur = $hariLiburNasional + $jumlahHariMinggu;
        
        // Array untuk menyimpan data kehadiran per karyawan
        $dataKehadiran = [];
        
        foreach ($karyawan as $k) {
            // Hitung jumlah hari dalam bulan yang dipilih
            $jumlahHari = Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;
            
            // Ambil presensi karyawan untuk bulan dan tahun yang dipilih
            $presensi = Presensi::where('karyawan_id', $k->id)
                ->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->get();
            
            // Hitung statistik kehadiran
            $hadir = $presensi->where('status', 'hadir')->count();
            $terlambat = $presensi->where('status', 'terlambat')->count();
            $alpha = $presensi->where('status', 'alpha')->count();
            
            // PERBAIKAN: Hitung izin yang disetujui dari tabel Izin, bukan dari presensi
            $izinDisetujui = Izin::where('karyawan_id', $k->id)
                ->where('status', 'disetujui')
                ->where(function($query) use ($awalBulan, $akhirBulan) {
                    // Izin yang overlap dengan bulan yang dipilih
                    $query->where(function($q) use ($awalBulan, $akhirBulan) {
                        // Izin dimulai dalam bulan ini
                        $q->whereBetween('tanggal_mulai', [$awalBulan, $akhirBulan])
                          // Atau izin berakhir dalam bulan ini
                          ->orWhereBetween('tanggal_selesai', [$awalBulan, $akhirBulan])
                          // Atau izin mencakup seluruh bulan ini
                          ->orWhere(function($q2) use ($awalBulan, $akhirBulan) {
                              $q2->where('tanggal_mulai', '<=', $awalBulan)
                                 ->where('tanggal_selesai', '>=', $akhirBulan);
                          });
                    });
                })
                ->get();
            
            // Hitung total hari izin dalam bulan ini
            $totalHariIzin = 0;
            foreach ($izinDisetujui as $izin) {
                $mulai = Carbon::parse($izin->tanggal_mulai);
                $selesai = Carbon::parse($izin->tanggal_selesai);
                
                // Pastikan tanggal dalam range bulan yang dipilih
                $mulaiEfektif = $mulai->lt($awalBulan) ? $awalBulan : $mulai;
                $selesaiEfektif = $selesai->gt($akhirBulan) ? $akhirBulan : $selesai;
                
                // Hitung selisih hari (inclusive)
                $hariIzin = $mulaiEfektif->diffInDays($selesaiEfektif) + 1;
                $totalHariIzin += $hariIzin;
            }
            
            // Total kehadiran (hadir + terlambat + izin yang disetujui + hari libur)
            $total = $hadir + $terlambat + $totalHariIzin + $totalHariLibur;
            
            // Tambahkan ke array
            $dataKehadiran[] = [
                'karyawan' => $k,
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'alpha' => $alpha,
                'izin' => $totalHariIzin, // Ganti dari izinCount ke totalHariIzin
                'libur' => $totalHariLibur, // Jumlah total hari libur (nasional + Minggu)
                'total' => $total,
                'jumlahHari' => $jumlahHari,
                'persentase' => $jumlahHari > 0 ? round(($total / $jumlahHari) * 100, 2) : 0
            ];
        }
        
        // Membuat data untuk dropdown bulan
        $bulanList = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        
        return [
            'dataKehadiran' => $dataKehadiran,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'bulanList' => $bulanList,
            'hariLiburNasional' => $hariLiburNasional,
            'jumlahHariMinggu' => $jumlahHariMinggu,
            'totalHariLibur' => $totalHariLibur
        ];
    }
}