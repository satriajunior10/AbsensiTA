<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Kehadiran Karyawan - RedCard Batam</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #198754;
      --primary-dark: #145c32;
      --sidebar-bg: #343a40;
      --content-bg: #f8f9fa;
      --box-bg: #ffffff;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--content-bg);
    }

    .sidebar {
      background-color: var(--sidebar-bg);
      padding-top: 2rem;
      color: white;
      min-height: 100vh;
    }

    .sidebar .sidebar-content {
      position: relative;
    }

    /* Logo Section in Sidebar */
    .sidebar-logo {
      text-align: center;
      padding: 20px 0 30px 0;
      border-bottom: 1px solid rgba(255,255,255,0.2);
      margin-bottom: 30px;
    }

    .sidebar-logo img {
      width: 60px;
      height: 60px;
      border-radius: 8px;
    }

    .sidebar-logo h4 {
      color: white;
      margin-top: 15px;
      font-weight: 600;
      font-size: 1.1rem;
    }

    .sidebar .btn {
      width: 100%;
      margin: 8px 0;
      padding: 10px;
      color: white;
      text-align: left;
      border-radius: 8px;
      font-weight: 500;
      background-color: var(--primary-color);
    }

    .sidebar .btn:hover {
      background-color: var(--primary-dark);
    }

    .sidebar .btn.active {
      background-color: var(--primary-dark);
    }

    /* Logout Button Special Styling */
    .sidebar .btn-logout {
      background-color: #dc3545;
      margin-top: 20px;
    }

    .sidebar .btn-logout:hover {
      background-color: #c82333;
    }

    .header {
      background-color: white;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      padding: 10px 20px;
    }

    .header .header-content {
      position: relative;
    }

    .header .logo img {
      height: 40px;
    }

    .header-date-time {
      color: #333;
      font-weight: 500;
    }

    .main-content {
      padding: 20px;
    }

    .content-box {
      background-color: var(--box-bg);
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .filter-box {
      background-color: #f0f0f0;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    .karyawan-info {
      background-color: #e9f7ef;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      border-left: 5px solid var(--primary-color);
    }

    .table-responsive {
      background-color: white;
      border-radius: 8px;
      overflow: hidden;
    }

    .badge-hadir {
      background-color: #27AE60;
      color: white;
    }

    .badge-terlambat {
      background-color: #F39C12;
      color: white;
    }

    .badge-alpha {
      background-color: #E74C3C;
      color: white;
    }

    .badge-izin {
      background-color: #3498DB;
      color: white;
    }
    
    .badge-libur {
      background-color: #8E44AD;
      color: white;
    }

    .photo-thumbnail {
      max-height: 60px;
      max-width: 60px;
      cursor: pointer;
      transition: all 0.2s;
      border: 2px solid #ddd;
      border-radius: 4px;
    }

    .photo-thumbnail:hover {
      transform: scale(1.1);
      border-color: var(--primary-color);
    }
    
    .section-title {
      font-weight: 600;
      color: var(--primary-dark);
      margin-top: 25px;
      margin-bottom: 15px;
      padding-bottom: 8px;
      border-bottom: 2px solid var(--primary-color);
    }

    .status-hadir {
      color: #27AE60;
      font-weight: bold;
    }

    .status-terlambat {
      color: #F39C12;
      font-weight: bold;
    }

    .status-alpha {
      color: #E74C3C;
      font-weight: bold;
    }
    
    .status-libur {
      color: #8E44AD;
      font-weight: bold;
    }

    .text-izin {
      color: #3498DB;
      font-weight: bold;
    }

    /* Location Link Styles */
    .location-link {
      color: var(--primary-color);
      text-decoration: none;
      font-size: 0.9rem;
      transition: all 0.2s;
    }

    .location-link:hover {
      color: var(--primary-dark);
      text-decoration: underline;
    }

    .location-icon {
      margin-right: 3px;
    }

    /* Hide location columns on small screens */
    @media (max-width: 1199.98px) {
      .location-column {
        display: none;
      }
    }

    /* Pagination Styles */
    .custom-pagination {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 0;
      list-style: none;
      margin-top: 20px;
    }

    .custom-pagination li {
      margin: 3px;
    }

    .custom-pagination .page-link {
      position: relative;
      display: block;
      padding: 0.375rem 0.75rem;
      color: var(--primary-color);
      text-decoration: none;
      background-color: #fff;
      border: 1px solid #dee2e6;
      border-radius: 0.25rem;
      transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
    }

    .custom-pagination .page-item.active .page-link {
      z-index: 3;
      color: #fff;
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }

    .custom-pagination .page-item.disabled .page-link {
      color: #6c757d;
      pointer-events: none;
      background-color: #fff;
      border-color: #dee2e6;
    }

    /* For mobile screens, show fewer pagination items */
    @media (max-width: 575.98px) {
      .custom-pagination .page-item:not(.active):not(:first-child):not(:last-child):not(.prev):not(.next) {
        display: none;
      }
      
      .custom-pagination .ellipsis {
        display: inline !important;
      }

      .custom-pagination .page-link {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
      }
    }

    /* Mobile Toggle Button */
    .sidebar-toggle {
      background: none;
      border: none;
      color: #333;
      padding: 8px 12px;
    }

    .sidebar-toggle:hover {
      background-color: #f8f9fa;
      color: #333;
    }

    /* Responsive styles */
    @media (max-width: 991.98px) {
      .sidebar {
        position: fixed;
        top: 56px;
        left: 0;
        height: calc(100vh - 56px);
        z-index: 1000;
        padding-top: 20px;
        transform: translateX(-100%);
        transition: transform 0.3s ease;
      }

      .sidebar.show {
        transform: translateX(0);
      }

      .content-box {
        padding: 15px;
      }
    }

    @media (max-width: 767.98px) {
      .header-date-time {
        display: none;
      }

      .main-content {
        padding: 10px;
      }

      .content-box {
        padding: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="container-fluid p-0">
    <!-- Header -->
    <div class="row m-0 header">
      <div class="col-12 d-flex justify-content-between align-items-center p-2 header-content">
        <!-- Sidebar Toggle (Mobile only) -->
        <button class="btn sidebar-toggle d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarCollapse" aria-controls="sidebarCollapse" aria-expanded="false" aria-label="Toggle sidebar">
          <i class="fas fa-bars"></i>
        </button>

        <!-- Logo -->
        <div class="logo">
          <a href="{{ route('hr.karyawan') }}">
            {{-- <img src="/image/logo redcard.jpg" alt="Logo"> --}}
          </a>
        </div>

        <!-- Time & User -->
        <div class="d-flex align-items-center">
          <div class="header-date-time">
            <span id="current-date">Tanggal Sekarang</span>
            <span class="ms-3" id="current-time">Jam Sekarang</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Sidebar + Main Content -->
    <div class="row m-0">
      <!-- Sidebar -->
      <div id="sidebarCollapse" class="col-md-2 col-12 sidebar collapse d-md-block">
        <div class="d-flex flex-column p-3 sidebar-content">
          <!-- Logo Section -->
          <div class="sidebar-logo">
            <img src="/image/logo redcard.jpg" alt="Logo">
            <h4>RedCard Batam</h4>
          </div>

          <!-- Navigation Menu -->
          <a href="{{ route('hr.dashboard') }}" class="btn sidebar-btn {{ request()->routeIs('hr.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home me-2"></i> Halaman Utama
          </a>
          <a href="{{ route('daftar.hadir') }}" class="btn sidebar-btn {{ request()->routeIs('daftar.hadir') ? 'active' : '' }}">
            <i class="fas fa-calendar-day me-2"></i> Daftar Hadir Karyawan
          </a>
          <a href="{{ route('hr.tambah') }}" class="btn sidebar-btn {{ request()->routeIs('tambah') ? 'active' : '' }}">
            <i class="fas fa-user-plus me-2"></i> Tambah Karyawan
          </a>
          <a href="{{ route('hr.karyawan') }}" class="btn sidebar-btn {{ request()->routeIs('hr.karyawan') ? 'active' : '' }}">
            <i class="fas fa-users-cog me-2"></i> Kelola Karyawan
          </a>
          <a href="{{ route('hr.setting-kantor') }}" class="btn sidebar-btn {{ request()->routeIs('hr.setting-kantor') ? 'active' : '' }}">
            <i class="fas fa-cog me-2"></i> Setting Kantor
          </a>
          
          <!-- Logout Button -->
          <a href="{{ route('logout') }}" class="btn btn-logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt me-2"></i> Keluar
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
          </form>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-md-10 main-content">
        <div class="content-box">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Detail Kehadiran Karyawan</h5>
            <a href="{{ route('daftar.hadir') }}?bulan={{ $bulan }}&tahun={{ $tahun }}" class="btn btn-secondary">
              <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
          </div>
          
          @if (session('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
          @endif

          @if (session('error'))
          <div class="alert alert-danger">
            {{ session('error') }}
          </div>
          @endif

          <!-- Informasi Karyawan -->
          <div class="karyawan-info mb-4">
            <div class="row">
              <div class="col-md-6">
                <p class="mb-1"><strong>NIK:</strong> {{ $karyawan->nik }}</p>
                <p class="mb-1"><strong>Nama:</strong> {{ $karyawan->nama }}</p>
                <p class="mb-0"><strong>Jabatan:</strong> {{ $karyawan->jabatan->nama_jabatan ?? '-' }}</p>
              </div>
              <div class="col-md-6">
                <p class="mb-1"><strong>No. HP:</strong> {{ $karyawan->no_hp }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ $karyawan->user->email ?? '-' }}</p>
                <p class="mb-0"><strong>Tanggal Masuk:</strong> {{ $karyawan->tanggal_masuk }}</p>
              </div>
            </div>
          </div>

          <!-- Filter Box -->
          <div class="filter-box mb-4">
            <form action="{{ route('karyawan.hadir.detail', $karyawan->id) }}" method="GET" class="row align-items-end">
              <div class="col-md-4 col-sm-6 mb-2">
                <label for="bulan" class="form-label">Bulan</label>
                <select name="bulan" id="bulan" class="form-select">
                  @foreach($bulanList as $key => $nama)
                    <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>{{ $nama }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4 col-sm-6 mb-2">
                <label for="tahun" class="form-label">Tahun</label>
                <select name="tahun" id="tahun" class="form-select">
                  @foreach($tahunList as $key => $nilai)
                    <option value="{{ $nilai }}" {{ $tahun == $nilai ? 'selected' : '' }}>{{ $nilai }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4 col-sm-12 mb-2">
                <button type="submit" class="btn btn-primary w-100">
                  <i class="fas fa-filter me-2"></i> Filter
                </button>
              </div>
            </form>
          </div>

          <!-- Data Presensi -->
          <h6 class="section-title"><i class="fas fa-calendar-check me-2"></i> Data Presensi</h6>
          
          <!-- Info alert for location columns -->
          <div class="alert alert-info d-xl-none">
            <i class="fas fa-info-circle me-2"></i>
            <small>Kolom lokasi dan verifikasi tersembunyi pada layar kecil. Gunakan layar lebih besar untuk melihat informasi lokasi dan verifikasi.</small>
          </div>

          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead class="table-dark">
                <tr>
                  <th>Tanggal</th>
                  <th>Status</th>
                  <th>Jam Masuk</th>
                  <th class="location-column">Lokasi Masuk</th>
                  <th class="location-column">Verifikasi Masuk</th>
                  <th>Foto Masuk</th>
                  <th>Jam Keluar</th>
                  <th class="location-column">Lokasi Keluar</th>
                  <th class="location-column">Verifikasi Keluar</th>
                  <th>Foto Keluar</th>
                </tr>
              </thead>
              <tbody>
                @forelse($presensi as $p)
                <tr>
                  <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d-m-Y') }}</td>
                  <td>
                    @if($p->status == 'hadir')
                      <span class="badge badge-hadir">Hadir</span>
                    @elseif($p->status == 'terlambat')
                      <span class="badge badge-terlambat">Terlambat</span>
                    @elseif($p->status == 'alpha')
                      <span class="badge badge-alpha">Alpha</span>
                    @elseif($p->status == 'izin')
                      <span class="badge badge-izin">Izin</span>
                    @elseif($p->status == 'libur')
                      <span class="badge badge-libur">Libur</span>
                    @else
                      <span class="badge bg-secondary">{{ ucfirst($p->status) }}</span>
                    @endif
                  </td>
                  <td>
                    @if($p->status == 'libur')
                      -
                    @else
                      {{ $p->jam_masuk ? \Carbon\Carbon::parse($p->jam_masuk)->format('H:i:s') : '-' }}
                    @endif
                  </td>
                  <td class="location-column">
                    @if($p->status == 'libur')
                      -
                    @elseif($p->latitude_masuk && $p->longitude_masuk)
                      <a href="https://www.google.com/maps?q={{ $p->latitude_masuk }},{{ $p->longitude_masuk }}" 
                         target="_blank" class="location-link" 
                         title="Lihat di Google Maps">
                        <i class="fas fa-map-marker-alt location-icon"></i>
                        {{ number_format($p->latitude_masuk, 6) }}, {{ number_format($p->longitude_masuk, 6) }}
                      </a>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td class="location-column text-center">
                    @if($p->status == 'libur')
                      <span class="badge bg-secondary">Hari Libur</span>
                    @elseif(isset($p->verifikasi_lokasi_masuk))
                      @if($p->verifikasi_lokasi_masuk)
                        <span class="badge bg-success">
                          <i class="fas fa-check-circle me-1"></i>Terverifikasi
                        </span>
                      @else
                        <span class="badge bg-danger">
                          <i class="fas fa-times-circle me-1"></i>Tidak Valid
                        </span>
                      @endif
                    @else
                      <span class="badge bg-secondary">-</span>
                    @endif
                  </td>
                  <td class="text-center">
                    @if($p->status == 'libur')
                      <span class="badge bg-secondary">Hari Libur</span>
                    @elseif($p->foto_masuk)
                      <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#fotoModal" 
                         data-foto="{{ Storage::disk('public')->exists('presensi/' . $p->foto_masuk) ? asset('storage/presensi/' . $p->foto_masuk) : asset('image/no-image.png') }}" 
                         data-title="Foto Absen Masuk - {{ \Carbon\Carbon::parse($p->tanggal)->format('d-m-Y') }} {{ $p->jam_masuk ? \Carbon\Carbon::parse($p->jam_masuk)->format('H:i:s') : '' }}">
                        <img src="{{ Storage::disk('public')->exists('presensi/' . $p->foto_masuk) ? asset('storage/presensi/' . $p->foto_masuk) : asset('image/no-image.png') }}" 
                              alt="Foto Masuk" class="img-thumbnail photo-thumbnail" 
                              onerror="this.onerror=null; this.src='{{ asset('image/no-image.png') }}';">
                      </a>
                    @else
                      <span class="badge bg-secondary">Tidak Ada</span>
                    @endif
                  </td>
                  <td>
                    @if($p->status == 'libur')
                      -
                    @else
                      {{ $p->jam_keluar ? \Carbon\Carbon::parse($p->jam_keluar)->format('H:i:s') : '-' }}
                      @if($p->keterangan && strpos($p->keterangan, 'Pulang awal') !== false)
                        <br><small class="text-warning">
                          <i class="fas fa-clock me-1"></i>Pulang Awal
                        </small>
                      @endif
                    @endif
                  </td>
                  <td class="location-column">
                    @if($p->status == 'libur')
                      -
                    @elseif($p->latitude_keluar && $p->longitude_keluar)
                      <a href="https://www.google.com/maps?q={{ $p->latitude_keluar }},{{ $p->longitude_keluar }}" 
                         target="_blank" class="location-link" 
                         title="Lihat di Google Maps">
                        <i class="fas fa-map-marker-alt location-icon"></i>
                        {{ number_format($p->latitude_keluar, 6) }}, {{ number_format($p->longitude_keluar, 6) }}
                      </a>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td class="location-column text-center">
                    @if($p->status == 'libur')
                      <span class="badge bg-secondary">Hari Libur</span>
                    @elseif(isset($p->verifikasi_lokasi_keluar))
                      @if($p->verifikasi_lokasi_keluar)
                        <span class="badge bg-success">
                          <i class="fas fa-check-circle me-1"></i>Terverifikasi
                        </span>
                      @else
                        <span class="badge bg-danger">
                          <i class="fas fa-times-circle me-1"></i>Tidak Valid
                        </span>
                      @endif
                    @else
                      <span class="badge bg-secondary">-</span>
                    @endif
                  </td>
                  <td class="text-center">
                    @if($p->status == 'libur')
                      <span class="badge bg-secondary">Hari Libur</span>
                    @elseif($p->foto_keluar)
                      <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#fotoModal" 
                         data-foto="{{ Storage::disk('public')->exists('presensi/' . $p->foto_keluar) ? asset('storage/presensi/' . $p->foto_keluar) : asset('image/no-image.png') }}" 
                         data-title="Foto Absen Keluar - {{ \Carbon\Carbon::parse($p->tanggal)->format('d-m-Y') }} {{ $p->jam_keluar ? \Carbon\Carbon::parse($p->jam_keluar)->format('H:i:s') : '' }}">
                        <img src="{{ Storage::disk('public')->exists('presensi/' . $p->foto_keluar) ? asset('storage/presensi/' . $p->foto_keluar) : asset('image/no-image.png') }}" 
                              alt="Foto Keluar" class="img-thumbnail photo-thumbnail" 
                              onerror="this.onerror=null; this.src='{{ asset('image/no-image.png') }}';">
                      </a>
                    @else
                      <span class="badge bg-secondary">Tidak Ada</span>
                    @endif
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="10" class="text-center">Tidak ada data presensi untuk periode ini</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Pagination for presensi -->
          @if($presensi->hasPages())
          <div class="pagination-container">
            <ul class="custom-pagination">
              {{-- Previous Page Link --}}
              @if($presensi->onFirstPage())
                <li class="page-item disabled">
                  <span class="page-link">&laquo;</span>
                </li>
              @else
                <li class="page-item">
                  <a class="page-link" href="{{ $presensi->previousPageUrl() }}" rel="prev">&laquo;</a>
                </li>
              @endif

              {{-- First Page Link if not close --}}
              @if($presensi->currentPage() > 3)
                <li class="page-item d-none d-sm-block">
                  <a class="page-link" href="{{ $presensi->url(1) }}">1</a>
                </li>
                @if($presensi->currentPage() > 4)
                  <li class="page-item disabled ellipsis d-none d-sm-block">
                    <span class="page-link">...</span>
                  </li>
                @endif
              @endif

              {{-- Pagination Elements --}}
              @for($i = max(1, $presensi->currentPage() - 1); $i <= min($presensi->lastPage(), $presensi->currentPage() + 1); $i++)
                <li class="page-item {{ $i == $presensi->currentPage() ? 'active' : '' }}">
                  <a class="page-link" href="{{ $presensi->url($i) }}">{{ $i }}</a>
                </li>
              @endfor

              {{-- Last Page Link if not close --}}
              @if($presensi->currentPage() < $presensi->lastPage() - 2)
                @if($presensi->currentPage() < $presensi->lastPage() - 3)
                  <li class="page-item disabled ellipsis d-none d-sm-block">
                    <span class="page-link">...</span>
                  </li>
                @endif
                <li class="page-item d-none d-sm-block">
                  <a class="page-link" href="{{ $presensi->url($presensi->lastPage()) }}">{{ $presensi->lastPage() }}</a>
                </li>
              @endif

              {{-- Next Page Link --}}
              @if($presensi->hasMorePages())
                <li class="page-item">
                  <a class="page-link" href="{{ $presensi->nextPageUrl() }}" rel="next">&raquo;</a>
                </li>
              @else
                <li class="page-item disabled">
                  <span class="page-link">&raquo;</span>
                </li>
              @endif
            </ul>
          </div>
          @endif

          <!-- Data Izin yang Disetujui -->
          <h6 class="section-title"><i class="fas fa-calendar-times me-2"></i> Data Izin yang Disetujui</h6>
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead class="table-dark">
                <tr>
                  <th>Jenis Izin</th>
                  <th>Tanggal Mulai</th>
                  <th>Tanggal Selesai</th>
                  <th>Jumlah Hari</th>
                  <th>Status</th>
                  <th>Alasan</th>
                  <th>Tanggal Pengajuan</th>
                </tr>
              </thead>
              <tbody>
                @forelse($izin as $item)
                <tr>
                  <td>{{ ucfirst(str_replace('_', ' ', $item->jenis_izin)) }}</td>
                  <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}</td>
                  <td>{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') }}</td>
                  <td>{{ $item->jumlah_hari }} hari</td>
                  <td>
                    <span class="badge badge-izin">{{ ucfirst($item->status) }}</span>
                  </td>
                  <td>{{ $item->alasan ?? '-' }}</td>
                  <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center">Tidak ada data izin yang disetujui untuk periode ini</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          
          <!-- Pagination for izin -->
          @if(isset($izinPagination) && $izinPagination->hasPages())
          <div class="pagination-container">
            <ul class="custom-pagination">
              {{-- Previous Page Link --}}
              @if($izinPagination->onFirstPage())
                <li class="page-item disabled">
                  <span class="page-link">&laquo;</span>
                </li>
              @else
                <li class="page-item">
                  <a class="page-link" href="{{ $izinPagination->previousPageUrl() }}" rel="prev">&laquo;</a>
                </li>
              @endif

              {{-- First Page Link if not close --}}
              @if($izinPagination->currentPage() > 3)
                <li class="page-item d-none d-sm-block">
                  <a class="page-link" href="{{ $izinPagination->url(1) }}">1</a>
                </li>
                @if($izinPagination->currentPage() > 4)
                  <li class="page-item disabled ellipsis d-none d-sm-block">
                    <span class="page-link">...</span>
                  </li>
                @endif
              @endif

              {{-- Pagination Elements --}}
              @for($i = max(1, $izinPagination->currentPage() - 1); $i <= min($izinPagination->lastPage(), $izinPagination->currentPage() + 1); $i++)
                <li class="page-item {{ $i == $izinPagination->currentPage() ? 'active' : '' }}">
                  <a class="page-link" href="{{ $izinPagination->url($i) }}">{{ $i }}</a>
                </li>
              @endfor

              {{-- Last Page Link if not close --}}
              @if($izinPagination->currentPage() < $izinPagination->lastPage() - 2)
                @if($izinPagination->currentPage() < $izinPagination->lastPage() - 3)
                  <li class="page-item disabled ellipsis d-none d-sm-block">
                    <span class="page-link">...</span>
                  </li>
                @endif
                <li class="page-item d-none d-sm-block">
                  <a class="page-link" href="{{ $izinPagination->url($izinPagination->lastPage()) }}">{{ $izinPagination->lastPage() }}</a>
                </li>
              @endif

              {{-- Next Page Link --}}
              @if($izinPagination->hasMorePages())
                <li class="page-item">
                  <a class="page-link" href="{{ $izinPagination->nextPageUrl() }}" rel="next">&raquo;</a>
                </li>
              @else
                <li class="page-item disabled">
                  <span class="page-link">&raquo;</span>
                </li>
              @endif
            </ul>
          </div>
          @endif
          
          <!-- Statistik Kehadiran -->
          <h6 class="section-title"><i class="fas fa-chart-pie me-2"></i> Statistik Kehadiran</h6>
          <div class="row text-center">
            <div class="col-md-2 col-6 mb-3">
              <div class="p-3 border rounded">
                <h3 class="text-success">{{ $presensi->where('status', 'hadir')->count() }}</h3>
                <p class="mb-0">Hadir</p>
              </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
              <div class="p-3 border rounded">
                <h3 class="text-warning">{{ $presensi->where('status', 'terlambat')->count() }}</h3>
                <p class="mb-0">Terlambat</p>
              </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
              <div class="p-3 border rounded">
                <h3 class="text-danger">{{ $presensi->where('status', 'alpha')->count() }}</h3>
                <p class="mb-0">Alpha</p>
              </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
              <div class="p-3 border rounded">
                <h3 class="text-primary">{{ $izin->count() }}</h3>
                <p class="mb-0">Izin</p>
              </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
              <div class="p-3 border rounded">
                <h3 style="color: #8E44AD;">{{ $presensi->where('status', 'libur')->count() }}</h3>
                <p class="mb-0">Libur</p>
              </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
              <div class="p-3 border rounded">
                <h3 class="text-secondary">{{ $presensi->count() }}</h3>
                <p class="mb-0">Total</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal untuk menampilkan foto lebih besar -->
  <div class="modal fade" id="fotoModal" tabindex="-1" aria-labelledby="fotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header" style="background-color: var(--primary-color); color: white;">
          <h5 class="modal-title" id="fotoModalLabel">Foto Absensi</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center">
          <img id="modalFoto" src="" alt="Foto Absensi" class="img-fluid rounded">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Fungsi untuk update tanggal dan waktu
    function updateDateTime() {
      const now = new Date();
      const date = now.toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      });
      const time = now.toLocaleTimeString('id-ID');
      
      const dateElement = document.getElementById('current-date');
      const timeElement = document.getElementById('current-time');
      
      if (dateElement && timeElement) {
        dateElement.textContent = date;
        timeElement.textContent = time;
      }
    }
    
    // Perbarui tanggal dan waktu setiap detik
    setInterval(updateDateTime, 1000);
    updateDateTime();
    
    // Untuk toggle sidebar di mobile
    document.addEventListener('DOMContentLoaded', function() {
      const sidebar = document.getElementById('sidebar');
      const sidebarToggle = document.getElementById('sidebarToggle');
      
      if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
          sidebar.classList.toggle('show');
        });
        
        // Tutup sidebar saat klik di luar sidebar pada mode mobile
        document.addEventListener('click', function(event) {
          if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target) && window.innerWidth < 992) {
            sidebar.classList.remove('show');
          }
        });
      }
      
      // Cek ukuran layar saat resize
      window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
          sidebar.classList.remove('show');
        }
      });
      
      // Script untuk menampilkan foto di modal
      const fotoModal = document.getElementById('fotoModal');
      if (fotoModal) {
        fotoModal.addEventListener('show.bs.modal', function (event) {
          const button = event.relatedTarget;
          const foto = button.getAttribute('data-foto');
          const title = button.getAttribute('data-title');
          
          const modalTitle = fotoModal.querySelector('.modal-title');
          const modalImg = document.getElementById('modalFoto');
          
          modalTitle.textContent = title;
          modalImg.src = foto;
        });
      }
    });
  </script>
</body>
</html>