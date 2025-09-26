<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Karyawan</title>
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

    .header {
      background-color: white;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      padding: 10px 20px;
    }

    /* .header .user-circle {
      width: 40px;
      height: 40px;
      background-color: #ccc;
      border-radius: 50%;
    } */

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
  </style>
</head>
<body>
  <div class="container-fluid p-0">
    <!-- Header -->
    <div class="row m-0 header">
      <div class="col-12 d-flex justify-content-between align-items-center p-2">
        <button class="btn btn-link d-md-none text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarCollapse" aria-controls="sidebarCollapse" aria-expanded="false" aria-label="Toggle sidebar">
          <i class="fas fa-bars"></i>
        </button>

        <div class="logo">
          <a href="{{ route('hr.dashboard') }}">
            <img src="/image/logo redcard.jpg" alt="Logo" style="height: 40px;">
          </a>
        </div>

        <div class="d-flex align-items-center">
          <div class="me-3 header-date-time">
            <span id="current-date">Tanggal Sekarang</span>
            <span class="ms-3" id="current-time">Jam Sekarang</span>
          </div>
          {{-- <div class="user-circle"></div> --}}
        </div>
      </div>
    </div>

    <!-- Sidebar + Main Content -->
    <div class="row m-0">
      <!-- Sidebar -->
      <div id="sidebarCollapse" class="col-md-2 col-12 sidebar collapse d-md-block">
        <div class="d-flex flex-column p-3">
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
            <i class="fas fa-users-cog me-2"></i> Setting kantor
          </a>
          <a href="{{ route('logout') }}" class="btn sidebar-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt me-2"></i> Keluar
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
          </form>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-md-10 main-content">
        <div class="welcome-box">
          <h5>Edit Profil Karyawan</h5>

          <!-- Form Edit Karyawan -->
      <form action="{{ route('hr.karyawan.update', $karyawan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="nik">NIK</label>
              <input type="text" id="nik" name="nik" class="form-control" value="{{ old('nik', $karyawan->nik) }}">
            </div>

            <div class="form-group">
              <label for="nama">Nama</label>
              <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $karyawan->nama) }}">
            </div>

            <div class="form-group">
              <label for="alamat">Alamat</label>
              <input type="text" id="alamat" name="alamat" class="form-control" value="{{ old('alamat', $karyawan->alamat) }}">
            </div>

            <div class="form-group">
              <label for="no_hp">Nomor Handphone</label>
              <input type="text" id="no_hp" name="no_hp" class="form-control" value="{{ old('no_hp', $karyawan->no_hp) }}">
            </div>

            <div class="form-group">
              <label for="tanggal_masuk">Tanggal Masuk</label>
              <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', $karyawan->tanggal_masuk) }}">
            </div>

            <div class="form-group">
              <label for="jabatan">Jabatan</label>
              <input type="text" class="form-control" value="{{ $karyawan->jabatan->nama_jabatan ?? '-' }}" readonly>
              <input type="hidden" name="jabatan_id" value="{{ $karyawan->jabatan_id }}">
            </div>

            {{-- < --}}{{-- div class="form-group">
              <label for="gaji_pokok">Gaji Pokok</label>
              <input type="text" class="form-control" value="Rp {{ number_format(optional($karyawan->jabatan)->gaji_pokok, 0, ',', '.') }}" readonly>
            </> --}}

            <!-- Tambahan: Jatah Cuti -->
            {{-- <div class="form-group">
              <label for="jatah_cuti">Jatah Cuti (hari)</label>
              <input type="number" id="jatah_cuti" name="jatah_cuti" class="form-control @error('jatah_cuti') is-invalid @enderror" value="{{ old('jatah_cuti', $karyawan->jatah_cuti) }}">
              @error('jatah_cuti')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div> --}}
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $karyawan->user->email ?? '') }}">
              @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="password">Password</label>
              <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak ingin mengubah password">
              @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="password_confirmation">Konfirmasi Password</label>
              <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
            </div>

            <div class="form-group">
              <label>Foto Profil Saat Ini</label><br>
              @if($karyawan->foto)
                <img src="{{ asset('storage/' . $karyawan->foto) }}" alt="Foto Profil" class="img-thumbnail mb-2" style="max-width: 150px;">
              @else
                <span>Foto tidak tersedia</span>
              @endif
            </div>

            <div class="form-group">
              <label for="foto">Ganti Foto Profil</label>
              <input type="file" id="foto" name="foto" class="form-control" onchange="previewImage(event)">
              <small class="text-muted">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.</small>
            </div>

            <div class="form-group">
              <label>Preview Foto</label><br>
              <img id="foto_preview" src="#" alt="Preview Foto" style="max-width: 150px; display:none;">
            </div>

            <button type="submit" class="btn btn-primary">Perbarui Profil</button>
          </div>
        </div>
      </form>


          <!-- Preview JS -->
          <script>
            function previewImage(event) {
              const reader = new FileReader();
              reader.onload = function () {
                const output = document.getElementById('foto_preview');
                output.src = reader.result;
                output.style.display = 'block';
              };
              reader.readAsDataURL(event.target.files[0]);
            }
          </script>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function updateTime() {
      const now = new Date();
      const date = now.toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      });
      const time = now.toLocaleTimeString('id-ID');
      document.getElementById('current-date').textContent = date;
      document.getElementById('current-time').textContent = time;
    }
    setInterval(updateTime, 1000);
    updateTime();
  </script>
</body>
</html>
