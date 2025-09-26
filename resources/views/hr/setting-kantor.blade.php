<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Setting Kantor</title>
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

    .header .logo img {
      height: 40px;
    }

    .header-date-time {
      color: #333;
      font-weight: 500;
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
    
    /* Form styling improvements */
    .form-container {
      background-color: var(--box-bg);
      border-radius: 10px;
      padding: 25px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      margin-bottom: 30px;
    }
    
    .form-section {
      border-bottom: 1px solid #eee;
      padding-bottom: 20px;
      margin-bottom: 20px;
    }
    
    .form-section:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }
    
    .form-section-title {
      color: var(--primary-dark);
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 15px;
    }
    
    #map {
      height: 300px;
      width: 100%;
      border-radius: 8px;
      margin-bottom: 15px;
      border: 1px solid #dee2e6;
    }
    
    .btn-save {
      background-color: var(--primary-color);
      padding: 10px 25px;
      font-weight: 500;
    }
    
    .btn-save:hover {
      background-color: var(--primary-dark);
    }
    
    .welcome-banner {
      background-color: var(--box-bg);
      border-radius: 10px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
      margin-bottom: 20px;
      padding: 15px !important;
    }
  </style>
</head>
<body>
  <div class="container-fluid p-0">
    <!-- Header -->
    <div class="row m-0 header">
      <div class="col-12 d-flex justify-content-between align-items-center p-2">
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
      <div class="d-flex flex-column p-3">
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
      <div id="mainContent" class="col-md-10 p-0 main-content">
        <!-- Welcome Banner -->
        <div class="p-3 text-center welcome-banner">
          <h5 class="mb-1" style="color: var(--primary-dark);">Pengaturan Kantor</h5>
          <small style="color: var(--primary-color);">RedCard Batam</small>
        </div>

        <div class="container-fluid px-4">
          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              {{ session('error') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          <div class="form-container">
            <form action="{{ route('hr.setting-kantor.update') }}" method="POST">
              @csrf
              @method('PUT')
              
              <!-- General Information Section -->
              <div class="form-section">
                <div class="form-section-title">
                  <i class="fas fa-info-circle me-2"></i>Informasi Umum
                </div>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="nama_kantor" class="form-label">Nama Kantor</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fas fa-building"></i></span>
                      <input type="text" class="form-control @error('nama_kantor') is-invalid @enderror" id="nama_kantor" name="nama_kantor" value="{{ old('nama_kantor', $setting->nama_kantor) }}">
                    </div>
                    @error('nama_kantor')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="alamat_kantor" class="form-label">Alamat Kantor</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                      <textarea class="form-control @error('alamat_kantor') is-invalid @enderror" id="alamat_kantor" name="alamat_kantor" rows="1">{{ old('alamat_kantor', $setting->alamat_kantor) }}</textarea>
                    </div>
                    @error('alamat_kantor')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              
              <!-- Location Section -->
              <div class="form-section">
                <div class="form-section-title">
                  <i class="fas fa-map-marked-alt me-2"></i>Lokasi Kantor
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold">Lokasi Kantor pada Peta</label>
                  <p class="text-muted small">Klik pada peta untuk memilih lokasi kantor atau geser marker untuk mengubah posisi</p>
                  <div id="map" class="shadow-sm"></div>
                </div>
                
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <label for="latitude" class="form-label">Latitude</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fas fa-arrows-alt-v"></i></span>
                      <input type="text" class="form-control @error('latitude') is-invalid @enderror" id="latitude" name="latitude" value="{{ old('latitude', $setting->latitude) }}">
                    </div>
                    @error('latitude')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-md-4 mb-3">
                    <label for="longitude" class="form-label">Longitude</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fas fa-arrows-alt-h"></i></span>
                      <input type="text" class="form-control @error('longitude') is-invalid @enderror" id="longitude" name="longitude" value="{{ old('longitude', $setting->longitude) }}">
                    </div>
                    @error('longitude')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-md-4 mb-3">
                    <label for="radius_absensi" class="form-label">Radius Absensi (meter)</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fas fa-circle-notch"></i></span>
                      <input type="number" class="form-control @error('radius_absensi') is-invalid @enderror" id="radius_absensi" name="radius_absensi" value="{{ old('radius_absensi', $setting->radius_absensi) }}" min="1">
                    </div>
                    @error('radius_absensi')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              
              <!-- Work Hours Section -->
              <div class="form-section">
                <div class="form-section-title">
                  <i class="fas fa-clock me-2"></i>Jam Kerja
                </div>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="jam_masuk" class="form-label">Jam Masuk</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fas fa-sign-in-alt"></i></span>
                      <input type="time" class="form-control @error('jam_masuk') is-invalid @enderror" id="jam_masuk" name="jam_masuk" value="{{ old('jam_masuk', $setting->jam_masuk) }}">
                    </div>
                    <small class="text-muted">Default: 08:00 WIB</small>
                    @error('jam_masuk')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="jam_keluar" class="form-label">Jam Keluar</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fas fa-sign-out-alt"></i></span>
                      <input type="time" class="form-control @error('jam_keluar') is-invalid @enderror" id="jam_keluar" name="jam_keluar" value="{{ old('jam_keluar', $setting->jam_keluar) }}">
                    </div>
                    <small class="text-muted">Default: 17:00 WIB</small>
                    @error('jam_keluar')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              
              <!-- Save Button -->
              <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-save text-white">
                  <i class="fas fa-save me-2"></i>Simpan Pengaturan
                </button>
              </div>
            </form>
          </div>

          <!-- Hari Libur Form Container -->
          <div class="form-container">
            <!-- Hari Libur Section -->
            <div class="form-section">
              <div class="form-section-title">
                <i class="fas fa-calendar-times me-2"></i>Pengaturan Hari Libur
              </div>
              
              <!-- Form Tambah Hari Libur -->
              <div class="card mb-4">
                <div class="card-header bg-light">
                  <h6 class="mb-0">Tambah Hari Libur</h6>
                </div>
                <div class="card-body">
                  <form action="{{ route('hr.tambah-hari-libur') }}" method="POST" id="formTambahLibur">
                    @csrf
                    <div class="row">
                      <div class="col-md-5 mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                          <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" required>
                        </div>
                        @error('tanggal')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>
                      <div class="col-md-5 mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                          <input type="text" class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" placeholder="Contoh: Tahun Baru, Idul Fitri, dsb." required>
                        </div>
                        @error('keterangan')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>
                      <div class="col-md-2 d-flex align-items-end mb-3">
                        <button type="submit" class="btn btn-success w-100">
                          <i class="fas fa-plus me-2"></i>Tambah
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Tabel Hari Libur -->
              <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                  <h6 class="mb-0">Daftar Hari Libur</h6>
                  <span class="badge bg-primary">{{ $hariLibur->count() }} Hari</span>
                </div>
                <div class="card-body">
                  @if($hariLibur->count() > 0)
                    <div class="table-responsive">
                      <table class="table table-hover table-striped">
                        <thead class="table-light">
                          <tr>
                            <th width="5%">No</th>
                            <th width="25%">Tanggal</th>
                            <th width="50%">Keterangan</th>
                            <th width="20%" class="text-center">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($hariLibur as $index => $libur)
                            <tr>
                              <td>{{ $index + 1 }}</td>
                              <td>{{ \Carbon\Carbon::parse($libur->tanggal)->format('d F Y') }}</td>
                              <td>{{ $libur->keterangan }}</td>
                              <td class="text-center">
                                <form action="{{ route('hr.hapus-hari-libur', $libur->id) }}" method="POST" class="d-inline">
                                  @csrf
                                  @method('DELETE')
                                  <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus hari libur ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                  </button>
                                </form>
                              </td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  @else
                    <div class="alert alert-info mb-0">
                      <i class="fas fa-info-circle me-2"></i>Belum ada hari libur yang ditambahkan.
                    </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Google Maps -->
  <script>
    let map, marker;

    function initMap() {
        const latitude = parseFloat(document.getElementById('latitude').value) || 1.1301;
        const longitude = parseFloat(document.getElementById('longitude').value) || 104.0529;
        const latLng = { lat: latitude, lng: longitude };
        
        map = new google.maps.Map(document.getElementById('map'), {
            center: latLng,
            zoom: 15
        });
        
        marker = new google.maps.Marker({
            position: latLng,
            map: map,
            draggable: true,
            title: 'Lokasi Kantor'
        });
        
        // Event listener untuk perubahan lokasi marker
        google.maps.event.addListener(marker, 'dragend', function() {
            updateCoordinates(marker.getPosition());
        });
        
        // Event listener untuk klik pada peta
        google.maps.event.addListener(map, 'click', function(event) {
            marker.setPosition(event.latLng);
            updateCoordinates(event.latLng);
        });
        
        // Tampilkan radius
        const radius = parseInt(document.getElementById('radius_absensi').value);
        const circle = new google.maps.Circle({
            map: map,
            radius: radius,
            fillColor: '#4A6FA5',
            fillOpacity: 0.3,
            strokeColor: '#4A6FA5',
            strokeOpacity: 0.8,
            strokeWeight: 2
        });
        circle.bindTo('center', marker, 'position');
        
        // Update circle ketika radius berubah
        document.getElementById('radius_absensi').addEventListener('change', function() {
            circle.setRadius(parseInt(this.value));
        });
    }
    
    function updateCoordinates(position) {
        document.getElementById('latitude').value = position.lat().toFixed(7);
        document.getElementById('longitude').value = position.lng().toFixed(7);
    }
  </script>
  <script 
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBWwwEmXfu-J_qB3oMEyECOwnBMGYotbKc&callback=initMap" 
    async 
    defer>
  </script>

  <!-- JavaScript for Sidebar Toggle and Date/Time Update -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');

        // Toggle sidebar on mobile
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('sidebar-collapsed');
                
                // If sidebar is now visible (not collapsed)
                if (!sidebar.classList.contains('sidebar-collapsed')) {
                    // Add a click event listener to the document to close the sidebar when clicking outside
                    setTimeout(() => {
                        const handleClickOutside = function(event) {
                            if (!sidebar.contains(event.target) && !document.getElementById('sidebarToggle').contains(event.target)) {
                                sidebar.classList.add('sidebar-collapsed');
                                document.removeEventListener('click', handleClickOutside);
                            }
                        };
                        document.addEventListener('click', handleClickOutside);
                    }, 10);
                }
            });
        }

        // Check screen size on load and resize
        function checkScreenSize() {
            if (window.innerWidth < 992) {
                sidebar.classList.add('sidebar-collapsed');
            } else {
                sidebar.classList.remove('sidebar-collapsed');
            }
        }

        // Run on page load
        checkScreenSize();
        
        // Run when window is resized
        window.addEventListener('resize', checkScreenSize);
    });

    // Fungsi untuk update tanggal dan waktu
    function updateDateTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const dateElement = document.getElementById('current-date');
        const timeElement = document.getElementById('current-time');
        
        if(dateElement && timeElement) {
            dateElement.textContent = now.toLocaleDateString('id-ID', options);
            timeElement.textContent = now.toLocaleTimeString('id-ID');
        }
    }
    
    // Memperbarui tanggal dan waktu setiap detik
    setInterval(updateDateTime, 1000);
    
    // Panggil fungsi saat halaman dimuat
    updateDateTime();

    // Hari Libur form validation
    document.addEventListener('DOMContentLoaded', function() {
      // Set default tanggal hari ini
      const today = new Date().toISOString().split('T')[0];
      const tanggalInput = document.getElementById('tanggal');
      if (tanggalInput) {
        tanggalInput.setAttribute('min', today);
        tanggalInput.value = today;
      }
      
      // Validasi form hari libur
      const formTambahLibur = document.getElementById('formTambahLibur');
      if (formTambahLibur) {
        formTambahLibur.addEventListener('submit', function(event) {
          const tanggal = document.getElementById('tanggal').value;
          const keterangan = document.getElementById('keterangan').value;
          
          let isValid = true;
          
          if (!tanggal) {
            alert('Tanggal hari libur harus diisi!');
            isValid = false;
          }
          
          if (!keterangan) {
            alert('Keterangan hari libur harus diisi!');
            isValid = false;
          }
          
          if (!isValid) {
            event.preventDefault();
          }
        });
      }
    });
  </script>
</body>
</html>