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
        <div id="mainContent" class="col p-0 main-content">
            <!-- Page Title Banner -->
            <div class="welcome-banner">
                <h5>Riwayat Presensi</h5>
                <small>RedCard Batam</small>
            </div>

            <!-- Content Container -->
            <div class="table-container">
                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Filter Box -->
                <div class="filter-box mb-4">
                    <form action="{{ route('presensi.riwayat') }}" method="GET" class="row align-items-end">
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

                <!-- Attendance Statistics -->
                <div class="stats-container">
                    <h6 class="section-title"><i class="fas fa-chart-pie me-2"></i> Statistik Kehadiran</h6>
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stats-box">
                                <h3 class="text-hadir">{{ $presensi->where('status', 'hadir')->count() }}</h3>
                                <p class="mb-0">Hadir</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stats-box">
                                <h3 class="text-terlambat">{{ $presensi->where('status', 'terlambat')->count() }}</h3>
                                <p class="mb-0">Terlambat</p>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="stats-box">
                                <h3 class="text-alpha">{{ $presensi->where('status', 'alpha')->count() }}</h3>
                                <p class="mb-0">Alpha</p>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="stats-box">
                                <h3 class="text-libur">{{ $presensi->where('status', 'libur')->count() }}</h3>
                                <p class="mb-0">Libur</p>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="stats-box">
                                <h3 class="text-cuti">{{ $izin->count() }}</h3>
                                <p class="mb-0">Izin</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Records Table -->
                <h6 class="section-title"><i class="fas fa-calendar-check me-2"></i> Data Presensi</h6>
                
                <!-- Info alert for location columns -->
                <div class="alert alert-info d-xl-none">
                    <i class="fas fa-info-circle me-2"></i>
                    <small>Kolom lokasi dan verifikasi tersembunyi pada layar kecil. Gunakan layar lebih besar untuk melihat informasi lokasi.</small>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped">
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
                                        {{-- @if(isset($p->jarak_masuk))
                                            <br><small class="text-muted">Jarak: {{ $p->jarak_masuk }}m</small>
                                        @endif --}}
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
                                        {{-- @if(isset($p->jarak_keluar))
                                            <br><small class="text-muted">Jarak: {{ $p->jarak_keluar }}m</small>
                                        @endif --}}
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

                <!-- Improved Responsive Pagination for attendance -->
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

                <!-- Leave Data Table -->
                <h6 class="section-title"><i class="fas fa-calendar-minus me-2"></i> Data Izin yang Disetujui</h6>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Jenis Izin</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Jumlah Hari</th>
                                <th>Status</th>
                                <th>Alasan</th>
                                {{-- <th class="location-column">Lokasi Pengajuan</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($izin as $c)
                            <tr>
                                <td>{{ ucfirst($c->jenis_izin) }}</td>
                                <td>{{ \Carbon\Carbon::parse($c->tanggal_mulai)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($c->tanggal_selesai)->format('d-m-Y') }}</td>
                                <td>{{ $c->jumlah_hari }} hari</td>
                                <td>
                                    <span class="badge badge-cuti">{{ ucfirst($c->status) }}</span>
                                </td>
                                <td>{{ $c->alasan_izin }}</td>
                                <td class="location-column">
                                    @if($c->jenis_izin == 'pulang_awal' && $c->latitude_pulang_awal && $c->longitude_pulang_awal)
                                        <a href="https://www.google.com/maps?q={{ $c->latitude_pulang_awal }},{{ $c->longitude_pulang_awal }}" 
                                           target="_blank" class="location-link" 
                                           title="Lihat lokasi pengajuan pulang awal">
                                            <i class="fas fa-map-marker-alt location-icon"></i>
                                            {{ number_format($c->latitude_pulang_awal, 6) }}, {{ number_format($c->longitude_pulang_awal, 6) }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data izin untuk periode ini</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Photo Modal -->
    <div class="modal fade" id="fotoModal" tabindex="-1" aria-labelledby="fotoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Sidebar toggle functionality
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('sidebar-collapsed');
                    
                    // Close sidebar when clicking outside
                    if (!sidebar.classList.contains('sidebar-collapsed')) {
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

            // Responsive sidebar
            function checkScreenSize() {
                if (window.innerWidth < 992) {
                    sidebar.classList.add('sidebar-collapsed');
                } else {
                    sidebar.classList.remove('sidebar-collapsed');
                }
            }

            // Initialize screen size check
            checkScreenSize();
            
            // Handle window resize
            window.addEventListener('resize', checkScreenSize);
            
            // Photo modal functionality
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

        // Date and time functionality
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
        
        // Update time every second
        setInterval(updateDateTime, 1000);
        
        // Initial time update
        updateDateTime();
    </script>
</body>
</html>