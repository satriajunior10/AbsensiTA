<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RedCard Batam - Riwayat Presensi</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        /* Variables */
        :root {
            --primary-color: #4A6FA5;
            --primary-light: #6989B9;
            --primary-dark: #2D4A6D;
            --secondary-color: #C6D8EA;
            --background-light: #EFF3F8;
            --text-dark: #2C3E50;
            --sidebar-bg: #E6EFF6;
            --header-bg: #F5F7FA;
            --card-bg: #F0F5FB;
            --welcome-bg: #E8F1FA;
            --logout-color: #dc3545;
            --logout-hover: #c82333;
            --logout-dark: #a71e2a;
        }

        /* Base Styles */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: var(--text-dark);
            background-color: var(--background-light);
            overflow-x: hidden;
        }

        /* Header Styles */
        .header {
            border-bottom: 1px solid var(--secondary-color);
            background-color: var(--header-bg);
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .logo img {
            height: 40px;
        }

        /* Sidebar Styles */
        .sidebar {
            border-right: 1px solid var(--secondary-color);
            background-color: var(--sidebar-bg);
            transition: all 0.3s ease;
            min-height: calc(100vh - 56px);
        }

        .sidebar-btn {
            text-align: left;
            margin-bottom: 12px;
            padding: 8px 15px;
            transition: all 0.3s;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            white-space: nowrap;
        }

        .sidebar-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        /* Special styling for logout button */
        .logout-btn {
            background-color: var(--logout-color) !important;
            color: white !important;
            border: none;
        }

        .logout-btn:hover {
            background-color: var(--logout-hover) !important;
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }

        .logout-btn:focus {
            background-color: var(--logout-dark) !important;
            color: white !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        /* Logo section di sidebar */
        .sidebar-logo {
            text-align: center;
            padding: 20px 15px;
            border-bottom: 1px solid var(--secondary-color);
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
            margin-bottom: 20px;
        }

        .sidebar-logo img {
            height: 50px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .sidebar-logo h6 {
            color: white;
            margin-top: 10px;
            margin-bottom: 0;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .sidebar-collapsed {
            width: 0;
            overflow: hidden;
            padding: 0 !important;
        }

        .toggle-sidebar {
            display: none;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 8px 12px;
            margin-right: 10px;
        }

        .toggle-sidebar:hover {
            background-color: var(--primary-dark);
        }

        /* Notifikasi Styles */
        .notification-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--primary-light);
            color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .notification-btn:hover {
            background-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: bold;
        }

        .notification-dropdown {
            min-width: 300px;
            max-width: 350px;
            max-height: 400px;
            overflow-y: auto;
            padding: 0;
        }

        .notification-item {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
            transition: background-color 0.2s;
        }

        .notification-item:hover {
            background-color: rgba(74, 111, 165, 0.05);
        }

        .notification-item.unread {
            background-color: rgba(74, 111, 165, 0.1);
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-approve {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
        }

        .notification-reject {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .notification-info {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }

        .notification-title {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0;
            color: var(--text-dark);
        }

        .notification-message {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 0;
        }

        .notification-time {
            font-size: 0.75rem;
            color: #adb5bd;
        }

        .notification-empty {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }

        /* Welcome Banner */
        .welcome-banner {
            border-bottom: 1px solid var(--secondary-color);
            background-color: var(--welcome-bg);
            padding: 15px;
            text-align: center;
        }

        .welcome-banner h5 {
            margin-bottom: 5px;
            color: var(--primary-dark);
        }

        .welcome-banner small {
            color: var(--primary-color);
        }

        /* Section Styles */
        .section-title {
            font-weight: 600;
            color: var(--primary-dark);
            margin-top: 25px;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--primary-color);
        }

        /* Content Container */
        .table-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        /* Filter Box */
        .filter-box {
            background-color: var(--card-bg);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        /* Stats Styles */
        .stats-container {
            margin: 20px 0;
        }

        .stats-box {
            padding: 15px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            text-align: center;
            margin-bottom: 15px;
        }

        .stats-box h3 {
            margin-bottom: 5px;
            font-weight: 600;
        }

        .stats-box p {
            color: var(--text-dark);
            margin-bottom: 0;
        }

        /* Status Badge Colors */
        .badge-terlambat {
            background-color: #F39C12;
            color: white;
        }

        .badge-hadir {
            background-color: #27AE60;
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

        /* Text Status Colors */
        .text-hadir {
            color: #27AE60;
        }

        .text-terlambat {
            color: #F39C12;
        }

        .text-alpha {
            color: #E74C3C;
        }

        .text-cuti {
            color: #3498DB;
        }
        
        .text-libur {
            color: #8E44AD;
        }

        /* Photo Thumbnail */
        .photo-thumbnail {
            max-height: 60px;
            max-width: 60px;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid var(--secondary-color);
        }

        .photo-thumbnail:hover {
            transform: scale(1.1);
            border-color: var(--primary-color);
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

        /* Responsive Table */
        .table-responsive {
            overflow-x: auto;
        }

        /* Hide location columns on small screens */
        @media (max-width: 1199.98px) {
            .location-column {
                display: none;
            }
        }

        /* Pagination */
        .pagination {
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .pagination .page-link {
            color: var(--primary-color);
            margin: 2px;
        }

        /* Custom Pagination styles for better responsiveness */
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
            .pagination .page-item:not(.active):not(:first-child):not(:last-child):not(.prev):not(.next) {
                display: none;
            }
            
            .pagination .ellipsis {
                display: inline !important;
            }

            .pagination .page-link {
                padding: 0.25rem 0.5rem;
                font-size: 0.875rem;
            }
        }

        /* Modal Styles */
        .modal-header {
            background-color: var(--primary-color);
            color: white;
        }

        /* Responsive Styles */
        @media (max-width: 767.98px) {
            .notification-dropdown {
                position: fixed !important;
                top: 56px !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                border-radius: 0 !important;
                transform: none !important;
            }
        }

        @media (max-width: 991.98px) {
            .toggle-sidebar {
                display: inline-block;
            }
            
            .sidebar {
                position: fixed;
                top: 56px;
                left: 0;
                height: calc(100vh - 56px);
                z-index: 1000;
                padding-top: 0px;
            }
            
            .sidebar-collapsed {
                left: -250px;
            }
            
            .main-content {
                width: 100%;
            }
            
            .table-container {
                margin: 10px;
                padding: 15px;
            }

            .sidebar-logo {
                padding: 15px 10px;
            }

            .sidebar-logo img {
                height: 40px;
            }

            .sidebar-logo h6 {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 767.98px) {
            .header-date-time {
                display: none;
            }
            
            .table-responsive {
                font-size: 0.9rem;
            }
            
            .table-container {
                margin: 10px;
                padding: 10px;
            }
            
            .stats-box h3 {
                font-size: 1.5rem;
            }

            .sidebar-logo {
                padding: 10px 5px;
            }

            .sidebar-logo img {
                height: 35px;
            }

            .sidebar-logo h6 {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 575.98px) {
            .welcome-banner h5 {
                font-size: 1rem;
            }

            .welcome-banner small {
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="container-fluid p-0">
        <div class="row m-0 header">
            <div class="col-12 d-flex justify-content-between align-items-center p-2">
                <!-- Left: Toggle & Logo -->
                <div class="d-flex align-items-center">
                    <button id="sidebarToggle" class="toggle-sidebar me-2">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>

                <!-- Right: Date, Time, Notifications & User -->
                <div class="d-flex align-items-center">
                    <div class="me-3 header-date-time">
                        <span id="current-date">Tanggal Sekarang</span>
                        <span class="ms-3" id="current-time">Jam Sekarang</span>
                    </div>
                    <div class="dropdown me-3">
                        <button class="notification-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            <!-- Uncomment if you have notifications -->
                            <!-- <span class="notification-badge">3</span> -->
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end notification-dropdown">
                            <li><h6 class="dropdown-header">Notifikasi</h6></li>
                            
                            <!-- Sample notifications - replace with your dynamic content -->
                            <li>
                                <a href="#" class="dropdown-item notification-item unread">
                                    <div class="d-flex align-items-center">
                                        <div class="notification-icon notification-approve">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div class="ms-3">
                                            <p class="notification-title">Izin Disetujui</p>
                                            <p class="notification-message">Pengajuan izin sakit Anda telah disetujui</p>
                                            <small class="notification-time">2 jam yang lalu</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="dropdown-item notification-item">
                                    <div class="d-flex align-items-center">
                                        <div class="notification-icon notification-info">
                                            <i class="fas fa-info"></i>
                                        </div>
                                        <div class="ms-3">
                                            <p class="notification-title">Pengumuman</p>
                                            <p class="notification-message">Jadwal kerja minggu depan telah diperbarui</p>
                                            <small class="notification-time">1 hari yang lalu</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            
                            <!-- Empty state example -->
                            <!-- <li>
                                <div class="notification-empty">
                                    <i class="fas fa-bell-slash mb-3" style="font-size: 2rem;"></i>
                                    <p>Tidak ada notifikasi</p>
                                </div>
                            </li> -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="row m-0">
       <!-- Left Navigation Sidebar -->
       <div id="sidebar" class="col-auto p-0 sidebar" style="min-height: calc(100vh - 56px);">
            <!-- Logo Section -->
            <div class="sidebar-logo">
                <a href="/dashboard">
                    <img src="/image/logo redcard.jpg" alt="RedCard Logo">
                </a>
                <h6>RedCard Batam</h6>
            </div>

            <!-- Menu Navigation -->
            <div class="d-flex flex-column px-3">
                <a href="{{ route('karyawan.dashboard') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('karyawan.dashboard') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-home me-2"></i> Halaman Utama
                </a>
                <a href="{{ route('presensi.riwayat') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('presensi.riwayat') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-history me-2"></i> Riwayat Absensi
                </a>
                <a href="{{ route('izin.create') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('izin.create') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-file-medical me-2"></i> Pengajuan Izin
                </a>
                <a href="{{ route('izin.status') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('izin.status') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-clipboard-list me-2"></i> Status Pengajuan Izin
                </a>
                <a href="{{ route('pulangawal.create') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('pulangawal.create') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-clock me-2"></i> Form Pulang Awal
                </a>
                <a href="{{ route('profile') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('profile') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-user me-2"></i> Profile Saya
                </a>
                <a href="{{ route('logout') }}" class="btn sidebar-btn logout-btn text-white"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Keluar
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div id="mainContent" class="col p-3 p-md-4 main-content">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="card izin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-file-medical me-2"></i> Form Pengajuan Izin</span>
                </div>
                <div class="card-body">
                    <!-- Info untuk izin setengah hari -->
                    <div class="alert-info-custom" id="info-setengah-hari" style="display: none;">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Info Izin Setengah Hari:</strong> Jika izin setengah hari disetujui, Anda dapat masuk kerja dari jam 08:00 WIB sampai 12:00 WIB tanpa dianggap terlambat. Setelah jam 12:00 WIB, keterlambatan akan tetap dihitung.
                    </div>

                    <form method="POST" action="{{ route('izin.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="jenis_izin" class="form-label">Jenis Izin <span class="text-danger">*</span></label>
                            <select class="form-select @error('jenis_izin') is-invalid @enderror" name="jenis_izin" id="jenis_izin" required>
                                <option value="">-- Pilih Jenis Izin --</option>
                                <option value="sakit" {{ old('jenis_izin') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="izin" {{ old('jenis_izin') == 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="izin setengah hari" {{ old('jenis_izin') == 'izin setengah hari' ? 'selected' : '' }}>Izin Setengah Hari</option>
                            </select>
                            @error('jenis_izin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                                   name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai') }}" 
                                   min="{{ date('Y-m-d') }}" required>
                            @error('tanggal_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                                   name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai') }}" 
                                   min="{{ date('Y-m-d') }}" required>
                            @error('tanggal_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="alasan_izin" class="form-label">Alasan Izin <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alasan_izin') is-invalid @enderror" 
                                      name="alasan_izin" id="alasan_izin" rows="3" required 
                                      placeholder="Jelaskan alasan pengajuan izin (minimal 10 karakter)...">{{ old('alasan_izin') }}</textarea>
                            @error('alasan_izin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Dokumen Pendukung <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                   name="foto" id="foto" accept="image/*,.pdf" required>
                            <small class="text-muted">Format: JPG, PNG, atau PDF. Maksimal 2MB. <strong>Wajib diisi!</strong></small>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary px-4" id="submit-btn">
                                <i class="fas fa-paper-plane me-2"></i>Ajukan Izin
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast untuk notifikasi baru -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    @if(session('toast_notification'))
    <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
        <div class="toast-header">
            <strong class="me-auto">{{ session('toast_notification.title') }}</strong>
            <small>Baru saja</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            {{ session('toast_notification.message') }}
        </div>
    </div>
    @endif
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Jam & Sidebar Toggle JS -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const jenisIzinSelect = document.getElementById('jenis_izin');
        const tanggalMulaiInput = document.getElementById('tanggal_mulai');
        const tanggalSelesaiInput = document.getElementById('tanggal_selesai');
        const infoSetengahHari = document.getElementById('info-setengah-hari');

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

        // Handle jenis izin change
        jenisIzinSelect.addEventListener('change', function() {
            if (this.value === 'izin setengah hari') {
                infoSetengahHari.style.display = 'block';
                // Set tanggal selesai sama dengan tanggal mulai untuk izin setengah hari
                if (tanggalMulaiInput.value) {
                    tanggalSelesaiInput.value = tanggalMulaiInput.value;
                    tanggalSelesaiInput.setAttribute('readonly', true);
                }
            } else {
                infoSetengahHari.style.display = 'none';
                tanggalSelesaiInput.removeAttribute('readonly');
            }
        });

        // Handle tanggal mulai change for izin setengah hari
        tanggalMulaiInput.addEventListener('change', function() {
            if (jenisIzinSelect.value === 'izin setengah hari') {
                tanggalSelesaiInput.value = this.value;
            }
            // Set minimum tanggal selesai
            tanggalSelesaiInput.setAttribute('min', this.value);
        });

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
        
        // Show toast notification if exists
        const liveToast = document.getElementById('liveToast');
        if (liveToast) {
            const toast = new bootstrap.Toast(liveToast);
            toast.show();
        }

        // Trigger change event on page load to handle old values
        jenisIzinSelect.dispatchEvent(new Event('change'));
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
    setInterval(updateDateTime, 1000);
    updateDateTime();
</script>
</body>
</html>