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
      <h2>Tambah Karyawan</h2>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

    <form action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="nik" class="form-label">NIK</label>
        <input type="text" name="nik" class="form-control" id="nik" value="{{ old('nik') }}">
        @error('nik')<div class="text-danger">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" id="nama" value="{{ old('nama') }}">
        @error('nama')<div class="text-danger">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}">
        @error('email')<div class="text-danger">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" class="form-control" id="password">
        @error('password')<div class="text-danger">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" id="alamat">{{ old('alamat') }}</textarea>
        @error('alamat')<div class="text-danger">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="no_hp" class="form-label">No HP</label>
        <input type="text" name="no_hp" class="form-control" id="no_hp" value="{{ old('no_hp') }}">
        @error('no_hp')<div class="text-danger">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" class="form-control" id="tanggal_masuk" value="{{ old('tanggal_masuk') }}">
        @error('tanggal_masuk')<div class="text-danger">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="foto" class="form-label">Foto</label>
        <input type="file" name="foto" class="form-control" id="foto" onchange="previewFoto(event)">
        <small class="text-muted">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.</small>
        @error('foto')<div class="text-danger">{{ $message }}</div>@enderror
        <img id="preview-image" alt="Preview Foto">
      </div>

      <div class="mb-3">
        <label for="jabatan_id" class="form-label">Jabatan</label>
        <select name="jabatan_id" class="form-select" id="jabatan_id">
          @foreach($jabatans as $jabatan)
            <option value="{{ $jabatan->id }}" {{ old('jabatan_id') == $jabatan->id ? 'selected' : '' }}>
              {{ $jabatan->nama_jabatan }}
            </option>
          @endforeach
        </select>
        @error('jabatan_id')<div class="text-danger">{{ $message }}</div>@enderror
      </div>
      {{-- <div class="mb-3">
        <label for="jatah_cuti" class="form-label">Jatah Cuti</label>
        <input type="number" name="jatah_cuti" class="form-control" id="jatah_cuti"
              value="{{ old('jatah_cuti', 12) }}" min="0" max="12">
        <small class="text-muted">Maksimal 12 hari per tahun. Bebas digunakan kapan saja.</small>
        @error('jatah_cuti')<div class="text-danger">{{ $message }}</div>@enderror
      </div> --}}


      <!-- Tambahkan field role -->
      <div class="mb-3">
          <label for="role" class="form-label">Role</label>
          <select name="role" class="form-select" id="role">
            <option value="karyawan" {{ old('role') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
            <option value="hr" {{ old('role') == 'hr' ? 'selected' : '' }}>HR</option>
            <option value="pimpinan" {{ old('role') == 'pimpinan' ? 'selected' : '' }}>Pimpinan</option>
          </select>
          @error('role')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

      <button type="submit" class="btn btn-primary">Tambah Karyawan</button>
    </form>

    <script>
      function previewFoto(event) {
        const reader = new FileReader();
        reader.onload = function(){
          const img = document.getElementById('preview-image');
          img.src = reader.result;
          img.style.display = 'block';
        }
        if (event.target.files.length > 0) {
          reader.readAsDataURL(event.target.files[0]);
        }
      }
    </script>

  <!-- Scripts -->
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