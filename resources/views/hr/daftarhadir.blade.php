<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard HR</title>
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

    /* Background Pattern - REMOVED */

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

    .welcome-box {
      background-color: var(--box-bg);
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .guide-box {
      background-color: #6c757d;
      padding: 25px;
      border-radius: 10px;
      color: white;
    }

    .guide-inner {
      background-color: var(--box-bg);
      padding: 20px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      gap: 20px;
      color: black;
    }

    .guide-inner .guide-image {
      width: 100px;
      height: 100px;
      background-color: #adb5bd;
      border-radius: 10px;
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
          <a href="{{ route('hr.dashboard') }}">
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
            <h4>RedCard batam</h4>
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
            <h5 class="mb-0">Daftar Hadir Karyawan</h5>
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

          <!-- Filter Box -->
          <div class="filter-box mb-4">
            <form action="{{ route('daftar.hadir') }}" method="GET" id="filterForm" class="row align-items-end">
              <div class="col-md-3 col-sm-6 mb-2">
                <label for="bulan" class="form-label">Bulan</label>
                <select name="bulan" id="bulan" class="form-select">
                  @foreach($bulanList as $key => $nama)
                    <option value="{{ $key }}" {{ (int)$bulan === (int)$key ? 'selected' : '' }}>{{ $nama }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 col-sm-6 mb-2">
                <label for="tahun" class="form-label">Tahun</label>
                <select name="tahun" id="tahun" class="form-select">
                  @foreach($tahunList as $key => $nilai)
                    <option value="{{ $nilai }}" {{ (int)$tahun === (int)$nilai ? 'selected' : '' }}>{{ $nilai }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-2 col-sm-4 mb-2">
                <button type="submit" class="btn btn-primary w-100">
                  <i class="fas fa-filter me-2"></i> Filter
                </button>
              </div>
              <div class="col-md-2 col-sm-4 mb-2">
                <a href="{{ route('daftar.hadir.export.excel') }}?bulan={{ $bulan }}&tahun={{ $tahun }}" class="btn btn-success w-100">
                  <i class="fas fa-file-excel me-2"></i> Excel
                </a>
              </div>
              <div class="col-md-2 col-sm-4 mb-2">
                <a href="{{ route('daftar.hadir.export.pdf') }}?bulan={{ $bulan }}&tahun={{ $tahun }}" class="btn btn-danger w-100" target="_blank">
                  <i class="fas fa-file-pdf me-2"></i> PDF
                </a>
              </div>
            </form>
          </div>

          <!-- Info Hari Libur -->
          <div class="alert alert-info mb-4">
            <div class="d-flex justify-content-between align-items-center">
              <span>Informasi Libur Bulan {{ $bulanList[$bulan] }} {{ $tahun }}:</span>
              <div>
                <span class="badge bg-primary">Libur Nasional: {{ $hariLiburNasional }}</span>
                <span class="badge bg-secondary ms-2">Hari Minggu: {{ $jumlahHariMinggu }}</span>
                <span class="badge badge-libur ms-2">Total Libur: {{ $totalHariLibur }}</span>
              </div>
            </div>
          </div>

          <!-- Desktop Table View -->
          <div class="table-responsive d-none d-sm-block">
            <table class="table table-bordered table-striped">
              <thead class="table-dark">
                <tr>
                  <th>No</th>
                  <th>NIK</th>
                  <th>Nama</th>
                  <th>Hadir</th>
                  <th>Terlambat</th>
                  <th>Alpha</th>
                  <th>Izin</th>
                  <th>Libur</th>
                  <th>Total Presensi</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($dataKehadiran as $index => $data)
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <td>{{ $data['karyawan']->nik }}</td>
                  <td>{{ $data['karyawan']->nama }}</td>
                  <td>
                    <span class="badge badge-hadir">{{ $data['hadir'] }}</span>
                  </td>
                  <td>
                    <span class="badge badge-terlambat">{{ $data['terlambat'] }}</span>
                  </td>
                  <td>
                    <span class="badge badge-alpha">{{ $data['alpha'] ?? 0 }}</span>
                  </td>
                  <td>
                    <span class="badge badge-izin">{{ $data['izin'] ?? 0 }}</span>
                  </td>
                  <td>
                    <span class="badge badge-libur">{{ $data['libur'] ?? 0 }}</span>
                  </td>
                  <td>{{ $data['total'] }} / {{ $data['jumlahHari'] }}</td>
                  <td>
                    <a href="{{ route('karyawan.hadir.detail', $data['karyawan']->id) }}?bulan={{ $bulan }}&tahun={{ $tahun }}" class="btn btn-sm btn-info">
                      <i class="fas fa-eye"></i> Detail
                    </a>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="10" class="text-center">Tidak ada data karyawan</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Mobile Card View -->
          <div class="d-block d-sm-none table-mobile-wrapper">
            <!-- Info Libur untuk Mobile -->
            <div class="mobile-card mb-3">
              <div class="mobile-card-header">
                Informasi Libur
              </div>
              <div class="mobile-card-body">
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Libur Nasional</div>
                  <div class="mobile-card-value">
                    <span class="badge bg-primary">{{ $hariLiburNasional }}</span>
                  </div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Hari Minggu</div>
                  <div class="mobile-card-value">
                    <span class="badge bg-secondary">{{ $jumlahHariMinggu }}</span>
                  </div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Total Libur</div>
                  <div class="mobile-card-value">
                    <span class="badge badge-libur">{{ $totalHariLibur }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Export Buttons untuk Mobile -->
            <div class="row gx-2 mb-3">
              <div class="col-6">
                <a href="{{ route('daftar.hadir.export.excel') }}?bulan={{ $bulan }}&tahun={{ $tahun }}" class="btn btn-success btn-sm w-100">
                  <i class="fas fa-file-excel me-2"></i> Export Excel
                </a>
              </div>
              <div class="col-6">
                <a href="{{ route('daftar.hadir.export.pdf') }}?bulan={{ $bulan }}&tahun={{ $tahun }}" class="btn btn-danger btn-sm w-100" target="_blank">
                  <i class="fas fa-file-pdf me-2"></i> Export PDF
                </a>
              </div>
            </div>

            @forelse($dataKehadiran as $index => $data)
            <div class="mobile-card">
              <div class="mobile-card-header">
                {{ $data['karyawan']->nama }}
              </div>
              <div class="mobile-card-body">
                <div class="mobile-card-item">
                  <div class="mobile-card-label">NIK</div>
                  <div class="mobile-card-value">{{ $data['karyawan']->nik }}</div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Hadir</div>
                  <div class="mobile-card-value">
                    <span class="badge badge-hadir">{{ $data['hadir'] }}</span>
                  </div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Terlambat</div>
                  <div class="mobile-card-value">
                    <span class="badge badge-terlambat">{{ $data['terlambat'] }}</span>
                  </div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Alpha</div>
                  <div class="mobile-card-value">
                    <span class="badge badge-alpha">{{ $data['alpha'] ?? 0 }}</span>
                  </div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Izin</div>
                  <div class="mobile-card-value">
                    <span class="badge badge-izin">{{ $data['izin'] ?? 0 }}</span>
                  </div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Libur</div>
                  <div class="mobile-card-value">
                    <span class="badge badge-libur">{{ $data['libur'] ?? 0 }}</span>
                  </div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Total Presensi</div>
                  <div class="mobile-card-value">{{ $data['total'] }} / {{ $data['jumlahHari'] }}</div>
                </div>
              </div>
              <div class="mobile-card-action">
                <a href="{{ route('karyawan.hadir.detail', $data['karyawan']->id) }}?bulan={{ $bulan }}&tahun={{ $tahun }}" class="btn btn-sm btn-info">
                  <i class="fas fa-eye"></i> Detail
                </a>
              </div>
            </div>
            @empty
            <div class="mobile-card">
              <div class="mobile-card-body text-center py-4">
                <p class="mb-0">Tidak ada data karyawan</p>
              </div>
            </div>
            @endforelse
          </div>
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
      const sidebar = document.getElementById('sidebarCollapse');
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
      
      // Debug filter values
      console.log('Filter values - bulan:', {{ $bulan }}, 'tahun:', {{ $tahun }});
      
      // Auto-submit form on select change
      const bulanSelect = document.getElementById('bulan');
      const tahunSelect = document.getElementById('tahun');
      
      if (bulanSelect) {
        bulanSelect.addEventListener('change', function() {
          document.getElementById('filterForm').submit();
        });
      }
      
      if (tahunSelect) {
        tahunSelect.addEventListener('change', function() {
          document.getElementById('filterForm').submit();
        });
      }
    });
  </script>
</body>
</html>