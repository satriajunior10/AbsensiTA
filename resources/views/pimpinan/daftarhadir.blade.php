
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Hadir Karyawan - RedCard Batam</title>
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

    .badge-cuti {
      background-color: #3498DB;
      color: white;
    }
    
    .badge-libur {
      background-color: #8E44AD;
      color: white;
    }

    .badge-izin {
      background-color: #2ECC71;
      color: white;
    }

    .progress-bar-hadir {
      background-color: #27AE60;
    }

    .progress-bar-terlambat {
      background-color: #F39C12;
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

      /* Mobile table responsive */
      .table-responsive {
        font-size: 0.875rem;
      }

      .table td, .table th {
        padding: 0.5rem 0.25rem;
        vertical-align: middle;
      }

      /* Stack table on mobile */
      @media (max-width: 575.98px) {
        .table-mobile-wrapper {
          display: block;
        }
        
        .table-mobile-wrapper table {
          display: none;
        }
        
        .mobile-card {
          background: white;
          border: 1px solid #ddd;
          border-radius: 8px;
          margin-bottom: 15px;
          padding: 15px;
          box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .mobile-card-header {
          background-color: var(--primary-color);
          color: white;
          padding: 10px;
          margin: -15px -15px 10px -15px;
          border-radius: 8px 8px 0 0;
          font-weight: bold;
        }
        
        .mobile-card-body {
          display: flex;
          flex-wrap: wrap;
          gap: 10px;
        }
        
        .mobile-card-item {
          flex: 1;
          min-width: 45%;
        }
        
        .mobile-card-label {
          font-weight: 600;
          font-size: 0.75rem;
          color: #666;
          margin-bottom: 2px;
        }
        
        .mobile-card-value {
          font-size: 0.875rem;
        }
        
        .mobile-card-action {
          width: 100%;
          text-align: center;
          margin-top: 10px;
          padding-top: 10px;
          border-top: 1px solid #eee;
        }
      }
    }
  </style>
</head>
<body>
  <div class="container-fluid p-0">
    <!-- Header -->
    <div class="row m-0 header">
      <div class="col-12 d-flex justify-content-between align-items-center p-2">
        <!-- Sidebar Toggle (Mobile only) -->
        <button class="btn btn-link d-md-none text-dark" type="button" id="sidebarToggle">
          <i class="fas fa-bars"></i>
        </button>

        <!-- Logo -->
        <div class="logo">
          <a href="{{ route('pimpinan.dashboard') }}">{{-- 
            <img src="/image/logo redcard.jpg" alt="Logo" style="height: 40px;"> --}}
          </a>
        </div>

        <!-- Time & User -->
        <div class="d-flex align-items-center">
          <div class="me-3 header-date-time">
            <span id="current-date">Tanggal Sekarang</span>
            <span class="ms-3" id="current-time">Jam Sekarang</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Sidebar + Main Content -->
    <div class="row m-0">
      <!-- Sidebar with Logo and Red Logout Button -->
      <div id="sidebarCollapse" class="col-md-2 col-12 sidebar collapse d-md-block">
        <div class="d-flex flex-column p-3 sidebar-content">
          <!-- Logo Section -->
          <div class="sidebar-logo">
            <img src="/image/logo redcard.jpg" alt="Logo">
            <h4>RedCard batam</h4>
          </div>

          <!-- Navigation Menu -->
          <a href="{{ route('pimpinan.dashboard') }}" class="btn sidebar-btn {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home me-2"></i> Halaman Utama
          </a>
          <a href="{{ route('pimpinan.daftarhadir') }}" class="btn sidebar-btn {{ request()->routeIs('pimpinan.daftarhadir') || request()->routeIs('pimpinan.hadir') ? 'active' : '' }}">
            <i class="fas fa-calendar-day me-2"></i> Daftar Hadir Karyawan
          </a>
          <a href="{{ route('pimpinan.pengajuan') }}" class="btn sidebar-btn {{ request()->routeIs('pimpinan.pengajuan') ? 'active' : '' }}">
            <i class="fas fa-calendar-check me-2"></i> Daftar Pengajuan Izin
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
            <form action="{{ route('pimpinan.hadir') }}" method="GET" id="filterForm" class="row align-items-end">
              <div class="col-md-4 col-sm-6 mb-2">
                <label for="bulan" class="form-label">Bulan</label>
                <select name="bulan" id="bulan" class="form-select">
                  @foreach($bulanList as $key => $nama)
                    <option value="{{ $key }}" {{ (int)$bulan === (int)$key ? 'selected' : '' }}>{{ $nama }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4 col-sm-6 mb-2">
                <label for="tahun" class="form-label">Tahun</label>
                <select name="tahun" id="tahun" class="form-select">
                  @foreach($tahunList as $key => $nilai)
                    <option value="{{ $nilai }}" {{ (int)$tahun === (int)$nilai ? 'selected' : '' }}>{{ $nilai }}</option>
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
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($data as $index => $item)
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <td>{{ $item['karyawan']->nik }}</td>
                  <td>{{ $item['karyawan']->nama }}</td>
                  <td>
                    <span class="badge badge-hadir">{{ $item['hadir'] }}</span>
                  </td>
                  <td>
                    <span class="badge badge-terlambat">{{ $item['terlambat'] }}</span>
                  </td>
                  <td>
                    <span class="badge badge-alpha">{{ $item['alpha'] }}</span>
                  </td>
                  <td>
                    <span class="badge badge-izin">{{ $item['izin'] }}</span>
                  </td>
                  <td>
                    <a href="{{ route('pimpinan.kehadiran.detail', $item['karyawan']->id) }}?bulan={{ $bulan }}&tahun={{ $tahun }}" class="btn btn-sm btn-info">
                      <i class="fas fa-eye"></i> Detail
                    </a>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="8" class="text-center">Tidak ada data karyawan</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Mobile Card View -->
          <div class="d-block d-sm-none table-mobile-wrapper">
            @forelse($data as $index => $item)
            <div class="mobile-card">
              <div class="mobile-card-header">
                {{ $item['karyawan']->nama }}
              </div>
              <div class="mobile-card-body">
                <div class="mobile-card-item">
                  <div class="mobile-card-label">NIK</div>
                  <div class="mobile-card-value">{{ $item['karyawan']->nik }}</div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Hadir</div>
                  <div class="mobile-card-value">
                    <span class="badge badge-hadir">{{ $item['hadir'] }}</span>
                  </div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Terlambat</div>
                  <div class="mobile-card-value">
                    <span class="badge badge-terlambat">{{ $item['terlambat'] }}</span>
                  </div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Alpha</div>
                  <div class="mobile-card-value">
                    <span class="badge badge-alpha">{{ $item['alpha'] }}</span>
                  </div>
                </div>
                <div class="mobile-card-item">
                  <div class="mobile-card-label">Izin</div>
                  <div class="mobile-card-value">
                    <span class="badge badge-izin">{{ $item['izin'] }}</span>
                  </div>
                </div>
              </div>
              <div class="mobile-card-action">
                <a href="{{ route('pimpinan.kehadiran.detail', $item['karyawan']->id) }}?bulan={{ $bulan }}&tahun={{ $tahun }}" class="btn btn-sm btn-info">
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