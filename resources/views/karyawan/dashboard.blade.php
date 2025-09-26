<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RedCard Batam</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Sweet Alert for notifications -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <style>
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

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: var(--text-dark);
            background-color: var(--background-light);
            overflow-x: hidden;
        }

        .sidebar-btn {
            text-align: left;
            margin-bottom: 12px;
            padding: 8px 15px;
            transition: all 0.3s;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            white-space: nowrap;
        }

        .sidebar-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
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

        .header {
            border-bottom: 1px solid var(--secondary-color);
            background-color: var(--header-bg);
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .sidebar {
            border-right: 1px solid var(--secondary-color);
            background-color: var(--sidebar-bg);
            transition: all 0.3s ease;
        }

        .sidebar-collapsed {
            width: 0;
            overflow: hidden;
            padding: 0 !important;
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

        .welcome-banner {
            border-bottom: 1px solid var(--secondary-color);
            background-color: var(--welcome-bg);
        }

        .employee-card {
            border: 1px solid var(--secondary-color);
            border-radius: 10px;
            margin: 15px;
            background-color: var(--card-bg);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .attendance-section {
            border: 1px solid var(--secondary-color);
            border-radius: 8px;
            background-color: white;
        }

        .camera-container {
            margin-top: 15px;
            border: 2px solid var(--primary-light);
            border-radius: 10px;
            padding: 10px;
            background-color: white;
            position: relative;
        }

        .action-btn {
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.2s;
        }

        .action-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .action-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            background-color: #6c757d !important;
        }

        .logo {
            font-weight: bold;
            color: var(--primary-dark);
            font-size: 1.2rem;
        }

        .user-circle {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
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

        /* Tampilan untuk foto referensi */
        .reference-photo {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 100px;
            height: 100px;
            border: 2px solid var(--primary-color);
            border-radius: 5px;
            background-size: cover;
            background-position: center;
            z-index: 10;
            display: none;
        }

        /* Overlay untuk hasil pencocokan wajah */
        .face-match-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            font-size: 24px;
            font-weight: bold;
            z-index: 20;
            border-radius: 10px;
            display: none;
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

        /* TAMBAHAN: Alert Check Out Styles */
        .checkout-alert {
            animation: fadeInUp 0.5s ease-out;
            border-left: 4px solid #28a745;
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        }

        .checkout-warning {
            animation: fadeInUp 0.5s ease-out;
            border-left: 4px solid #ffc107;
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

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

        /* Responsive styles */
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

            .main-content {
                width: 100%;
            }

            .employee-card {
                margin: 10px;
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

            .action-btn-container {
                flex-direction: column;
                gap: 10px;
            }

            .action-btn {
                width: 100%;
            }

            .employee-card {
                margin: 5px;
                padding: 10px !important;
            }

            .attendance-section {
                padding: 10px !important;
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
            .camera-container {
                padding: 5px;
            }

            .welcome-banner h5 {
                font-size: 1rem;
            }

            .welcome-banner small {
                font-size: 0.75rem;
            }

            .reference-photo {
                width: 70px;
                height: 70px;
            }
        }

        .office-hours-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 8px;
            border-left: 4px solid var(--primary-color);
        }

        .office-hours-section h6 {
            margin-bottom: 15px;
            font-weight: 600;
        }

        .office-hours-section small {
            display: block;
            margin-bottom: 3px;
            font-weight: 500;
        }

        .alert {
            border-radius: 6px;
            border: none;
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
        }
    </style>
</head>

<body>
    <div class="container-fluid p-0">
        <!-- Header Row -->
        <div class="row m-0 header">
            <div class="col-12 d-flex justify-content-between align-items-center p-2">
                <!-- Kiri: Tombol Sidebar -->
                <div class="d-flex align-items-center">
                    <button id="sidebarToggle" class="toggle-sidebar me-2">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                </div>

                <!-- Kanan: Tanggal, Jam, dan Ikon User -->
                <div class="d-flex align-items-center">
                    <div class="me-3 header-date-time">
                        <span id="current-date">Tanggal Sekarang</span>
                        <span class="ms-3" id="current-time">Jam Sekarang</span>
                    </div>
                    <div class="dropdown me-3">
                        <button class="notification-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            @if(isset($unreadCount) && $unreadCount > 0)
                                <span class="notification-badge">{{ $unreadCount }}</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end notification-dropdown">
                            <li><h6 class="dropdown-header">Notifikasi</h6></li>
                            
                            @if(isset($notifications) && count($notifications) > 0)
                                @foreach($notifications as $notification)
                                    <li>
                                        <a href="{{ route('notification.read', $notification->id) }}" class="dropdown-item notification-item {{ $notification->is_read ? '' : 'unread' }}">
                                            <div class="d-flex align-items-center">
                                                <div class="notification-icon 
                                                    @if($notification->type == 'Disetujui') notification-approve 
                                                    @elseif($notification->type == 'Ditolak') notification-reject 
                                                    @else notification-info @endif">
                                                    @if($notification->type == 'Disetujui')
                                                        <i class="fas fa-check"></i>
                                                    @elseif($notification->type == 'Ditolak')
                                                        <i class="fas fa-times"></i>
                                                    @else
                                                        <i class="fas fa-info"></i>
                                                    @endif
                                                </div>
                                                <div class="ms-3">
                                                    <p class="notification-title">{{ $notification->title }}</p>
                                                    <p class="notification-message">{{ Str::limit($notification->message, 50) }}</p>
                                                    <small class="notification-time">{{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                                <li><hr class="dropdown-divider"></li>
                            @else
                                <li>
                                    <div class="notification-empty">
                                        <i class="fas fa-bell-slash mb-3" style="font-size: 2rem;"></i>
                                        <p>Tidak ada notifikasi</p>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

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


        <!-- Main Content Area -->
        <div id="mainContent" class="col p-0 main-content">
            <!-- Welcome Banner -->
            {{-- <div class="p-3 text-center welcome-banner">
                <h5 class="mb-1" style="color: var(--primary-dark);">Selamat Datang Di RedCard Batam</h5>
                <small style="color: var(--primary-color);">Best printing company</small>
            </div>
 --}}
            <!-- Notifikasi Hari Libur dan Pesan Lainnya -->
            @if(isset($isHoliday) && $isHoliday)
                <div class="alert alert-info mx-4 mt-2">
                    <i class="fas fa-calendar-day me-2"></i> {{ $holidayMessage }}
                </div>
            @elseif(isset($infoMessage))
                <div class="alert alert-warning mx-4 mt-2">
                    <i class="fas fa-info-circle me-2"></i> {{ $infoMessage }}
                </div>
            @endif

            <!-- TAMBAHAN: Dynamic Check Out Alert -->
            <div id="checkoutAlert" class="alert mx-4 mt-2" style="display: none;">
                <div class="d-flex align-items-center">
                    <i id="checkoutAlertIcon" class="fas me-2"></i>
                    <div>
                        <div id="checkoutAlertTitle" class="fw-bold"></div>
                        <div id="checkoutAlertMessage" class="mt-1"></div>
                    </div>
                </div>
            </div>

          <!-- Employee Info Card -->
                    <!-- Employee Info Card -->
                    <div class="employee-card" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 15px; padding: 20px; margin-bottom: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); position: relative; overflow: hidden;">
                        <!-- Background Pattern -->
                        <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%; opacity: 0.3;"></div>
                        <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; opacity: 0.2;"></div>
                        
                        <!-- Employee Info -->
                        <div class="d-flex align-items-center mb-3" style="position: relative; z-index: 2;">
                            <div class="me-3" style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                                <i class="fas fa-user" style="font-size: 24px; color: white;"></i>
                            </div>
                            <div>
                                <h5 style="color: white; margin: 0; font-weight: 600; font-size: 1.2rem;">{{ Auth::user()->name }}</h5>
                                <div style="color: rgba(255,255,255,0.9); font-size: 0.9rem; margin-top: 2px;">
                                    <i class="fas fa-id-badge me-1"></i>{{ $karyawan->nik ?? 'ID tidak tersedia' }}
                                </div>
                                <div style="color: rgba(255,255,255,0.9); font-size: 0.9rem; margin-top: 2px;">
                                    <i class="fas fa-briefcase me-1"></i>{{ $karyawan->jabatan->nama_jabatan ?? 'Jabatan tidak tersedia' }}
                                </div>
                            </div>
                        </div>

                        <!-- Combined Office Hours & Attendance Section -->
                        <div class="p-3 rounded mb-3" style="background: rgba(255,255,255,0.95); border-radius: 12px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); position: relative; z-index: 2;">
                            <div class="row">
                                <div class="col-12">
                                    <h6 style="color: var(--primary-dark); margin-bottom: 15px; font-weight: 600;">
                                        <i class="fas fa-clock me-2" style="color: var(--primary-color);"></i>Jam Kerja & Presensi
                                    </h6>
                                </div>
                                
                                <!-- Office Hours -->
                                <div class="col-6">
                                    <small style="color: #666; font-weight: 500;">Jam Kerja:</small>
                                    <div style="font-weight: 600; color: var(--primary-color); font-size: 0.95rem;">
                                        {{ $settingKantor->jam_masuk ? \Carbon\Carbon::parse($settingKantor->jam_masuk)->format('H:i') : '08:00' }} - 
                                        {{ $settingKantor->jam_keluar ? \Carbon\Carbon::parse($settingKantor->jam_keluar)->format('H:i') : '17:00' }}
                                    </div>
                                </div>
                                
                                <!-- Date -->
                                <div class="col-6">
                                    <small style="color: #666; font-weight: 500;">Tanggal:</small>
                                    <div style="font-weight: 600; color: var(--primary-color); font-size: 0.95rem;" id="display-date">
                                        {{ date('d-m-Y') }}
                                    </div>
                                </div>
                                
                                <!-- Attendance Status -->
                                <div class="col-6 mt-3">
                                    <small style="color: #666; font-weight: 500;">Jam Masuk:</small>
                                    <div style="font-weight: 600; color: var(--primary-color); font-size: 0.95rem;">
                                        {{ $statusMasuk ?? '-' }}
                                    </div>
                                </div>
                                <div class="col-6 mt-3">
                                    <small style="color: #666; font-weight: 500;">Jam Keluar:</small>
                                    <div style="font-weight: 600; color: var(--primary-color); font-size: 0.95rem;">
                                        {{ $statusKeluar ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Status Info -->
                    <div class="mb-3">
                        @if($statusMasuk && !$statusKeluar)
                            <div class="alert alert-info py-2" style="font-size: 0.9rem;">
                                <i class="fas fa-info-circle me-2"></i>
                                Anda sudah check-in pada {{ \Carbon\Carbon::parse($statusMasuk)->format('H:i') }}
                            </div>
                        @elseif($statusMasuk && $statusKeluar)
                            <div class="alert alert-success py-2" style="font-size: 0.9rem;">
                                <i class="fas fa-check-circle me-2"></i>
                                Absensi hari ini sudah lengkap
                            </div>
                        @else
                            <div class="alert alert-warning py-2" style="font-size: 0.9rem;">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Silakan lakukan check-in terlebih dahulu
                            </div>
                        @endif
                    </div>

                    <!-- Attendance Buttons -->
                    <div class="d-flex justify-content-between mb-3 action-btn-container">
                        <button class="btn px-4 text-white action-btn" id="absenMasuk"
                            style="background-color: var(--primary-color);"
                            {{ isset($disableMasuk) && $disableMasuk ? 'disabled' : ($statusMasuk ? 'disabled' : '') }}>
                            <i class="fas fa-sign-in-alt me-2"></i> Check In
                        </button>
                        <button class="btn px-4 text-white action-btn" id="absenKeluar"
                            style="background-color: var(--primary-color);"
                            {{ isset($disableKeluar) && $disableKeluar ? 'disabled' : (!$statusMasuk || $statusKeluar ? 'disabled' : '') }}>
                            <i class="fas fa-sign-out-alt me-2"></i> Check Out
                        </button>
                        <!-- Tombol Ajukan Izin -->
                        <a href="{{ route('izin.create') }}" class="btn px-4 text-white action-btn"
                            style="background-color: var(--primary-color);">
                            <i class="fas fa-calendar-plus me-2"></i> Ajukan Izin
                        </a>
                    </div>

                    <!-- Camera Section -->
                    <div class="camera-container">
                        <video id="video" width="100%" height="220" autoplay muted
                            class="rounded border"></video>
                        <canvas id="canvas" width="100%" height="220" style="display:none;"></canvas>

                        <!-- Foto referensi karyawan (akan diisi dari API) -->
                        <div id="referencePhoto" class="reference-photo"></div>

                        <!-- Overlay untuk hasil pencocokan wajah -->
                        <div id="faceMatchOverlay" class="face-match-overlay"></div>

                        <p id="status" class="mt-2 text-center" style="color: var(--primary-dark);">Menyiapkan
                            kamera dan lokasi...</p>
                    </div>

                    <!-- Hidden Form -->
                    <form id="absensiForm" method="POST" action="{{ route('absensi.store') }}">
                        @csrf
                        <input type="hidden" name="image" id="image">
                        <input type="hidden" name="lokasi" id="lokasi">
                        <input type="hidden" name="tipe" id="tipe">
                        <input type="hidden" name="client_timestamp" id="client_timestamp">
                        <input type="hidden" name="keterangan" id="keterangan">
                    </form>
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

    <!-- Bootstrap JS, SweetAlert, and FaceAPI -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
    <script src="{{ asset('js/face-api.min.js') }}"></script>
    <script>
        // Definisikan variabel untuk hari libur
        const isHoliday = {{ isset($isHoliday) && $isHoliday ? 'true' : 'false' }};
        const holidayMessage = "{{ isset($holidayMessage) ? $holidayMessage : '' }}";
        
        // IMPORTANT: Ambil jam keluar dari setting kantor (format H:i)
        const jamKeluarKantor = "{{ $settingKantor->jam_keluar ? \Carbon\Carbon::parse($settingKantor->jam_keluar)->format('H:i') : '17:00' }}";
        
        // Status absensi dari server
        const statusMasuk = "{{ $statusMasuk ?? '' }}";
        const statusKeluar = "{{ $statusKeluar ?? '' }}";
        
        // TAMBAHAN: Variabel untuk tracking alert
        let checkoutAlertShown = false;
        let checkoutAvailableNotified = false;
        
        // Show toast notification if exists
        const liveToast = document.getElementById('liveToast');
        if (liveToast) {
            const toast = new bootstrap.Toast(liveToast);
            toast.show();
        }
        
        // Token CSRF untuk request AJAX
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('sidebar-collapsed');

            // If sidebar is now visible (not collapsed)
            if (!sidebar.classList.contains('sidebar-collapsed')) {
                // Add a click event listener to the document to close the sidebar when clicking outside
                setTimeout(() => {
                    const handleClickOutside = function(event) {
                        if (!sidebar.contains(event.target) && !document.getElementById('sidebarToggle')
                            .contains(event.target)) {
                            sidebar.classList.add('sidebar-collapsed');
                            document.removeEventListener('click', handleClickOutside);
                        }
                    };
                    document.addEventListener('click', handleClickOutside);
                }, 10);
            }
        });

        // Check screen size on load and resize
        function checkScreenSize() {
            const sidebar = document.getElementById('sidebar');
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

        // TAMBAHAN: Fungsi untuk menampilkan alert check out
        function showCheckoutAlert(type, title, message, icon) {
            const alertElement = document.getElementById('checkoutAlert');
            const iconElement = document.getElementById('checkoutAlertIcon');
            const titleElement = document.getElementById('checkoutAlertTitle');
            const messageElement = document.getElementById('checkoutAlertMessage');
            
            // Reset classes
            alertElement.className = 'alert mx-4 mt-2';
            
            // Set content
            iconElement.className = `fas me-2 ${icon}`;
            titleElement.textContent = title;
            messageElement.textContent = message;
            
            // Add appropriate classes and show
            if (type === 'success') {
                alertElement.classList.add('checkout-alert');
                alertElement.style.color = '#155724';
            } else if (type === 'warning') {
                alertElement.classList.add('checkout-warning');
                alertElement.style.color = '#856404';
            }
            
            alertElement.style.display = 'block';
            
            // Add pulse animation for checkout available notification
            if (type === 'success') {
                alertElement.classList.add('pulse-animation');
                setTimeout(() => {
                    alertElement.classList.remove('pulse-animation');
                }, 3000);
            }
        }

        // Fungsi untuk update tanggal dan waktu
        function updateDateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const dateElement = document.getElementById('current-date');
            const timeElement = document.getElementById('current-time');

            if (dateElement && timeElement) {
                dateElement.textContent = now.toLocaleDateString('id-ID', options);
                timeElement.textContent = now.toLocaleTimeString('id-ID');
            }
            
            // UPDATE: Cek dan update status tombol check out berdasarkan jam keluar kantor
            updateCheckOutButtonStatus();
        }

        // UPDATED: Fungsi untuk mengecek status tombol check out dengan alert
        function updateCheckOutButtonStatus() {
            const now = new Date();
            const currentTime = now.getHours() * 60 + now.getMinutes(); // Convert to minutes
            
            // Parse jam keluar kantor
            const [jamKeluar, menitKeluar] = jamKeluarKantor.split(':').map(Number);
            const cutoffTime = jamKeluar * 60 + menitKeluar; // Convert to minutes
            
            const checkOutBtn = document.getElementById('absenKeluar');
            
            // PERBAIKAN: Jika sudah check out, disable semua tombol absensi
            if (statusKeluar) {
                // Sudah check out - disable semua tombol absensi
                document.getElementById('absenMasuk').disabled = true;
                document.getElementById('absenKeluar').disabled = true;
                
                document.getElementById('absenMasuk').innerHTML = '<i class="fas fa-check me-2"></i> Sudah Check In';
                document.getElementById('absenKeluar').innerHTML = '<i class="fas fa-check me-2"></i> Sudah Check Out';
                
                // Update status kamera
                if (!isHoliday) {
                    document.getElementById('status').innerText = 'Absensi hari ini sudah lengkap.';
                }
                return;
            }
            
            // Jika sudah check in tapi belum check out
            if (statusMasuk && !statusKeluar) {
                // Hitung waktu tersisa sampai bisa check out
                const timeUntilCheckout = cutoffTime - currentTime;
                const hoursLeft = Math.floor(timeUntilCheckout / 60);
                const minutesLeft = timeUntilCheckout % 60;
                
                if (currentTime < cutoffTime) {
                    // Belum waktu check out
                    checkOutBtn.disabled = true;
                    checkOutBtn.innerHTML = '<i class="fas fa-clock me-2"></i> Belum Waktu Check Out';
                    checkOutBtn.title = `Check out tersedia pada jam ${jamKeluarKantor}`;
                    
                    // TAMBAHAN: Tampilkan alert countdown
                    if (timeUntilCheckout > 0 && timeUntilCheckout <= 60 && !checkoutAlertShown) {
                        // 1 jam sebelum checkout (60 menit)
                        let countdownMessage = '';
                        if (hoursLeft > 0) {
                            countdownMessage = `${hoursLeft} jam ${minutesLeft} menit lagi`;
                        } else {
                            countdownMessage = `${minutesLeft} menit lagi`;
                        }
                        
                        showCheckoutAlert(
                            'warning',
                            '⏰ Menuju Waktu Check Out',
                            `Anda dapat melakukan check out dalam ${countdownMessage} (jam ${jamKeluarKantor})`,
                            'fa-clock'
                        );
                        checkoutAlertShown = true;
                    }
                } else {
                    // Sudah waktu check out
                    checkOutBtn.disabled = false;
                    checkOutBtn.innerHTML = '<i class="fas fa-sign-out-alt me-2"></i> Check Out';
                    checkOutBtn.title = '';
                    
                    // TAMBAHAN: Tampilkan alert checkout tersedia (hanya sekali)
                    if (!checkoutAvailableNotified) {
                        showCheckoutAlert(
                            'success',
                            '✅ Waktu Check Out Telah Tiba!',
                            `Anda sudah bisa melakukan check out sekarang. Jam kerja berakhir pada ${jamKeluarKantor}`,
                            'fa-check-circle'
                        );
                        checkoutAvailableNotified = true;
                        
                        // TAMBAHAN: Sweet Alert untuk notifikasi lebih menarik perhatian
                        Swal.fire({
                            title: '🕒 Waktu Check Out!',
                            text: `Anda sudah bisa melakukan check out sekarang (${jamKeluarKantor})`,
                            icon: 'info',
                            confirmButtonColor: '#4A6FA5',
                            confirmButtonText: 'Siap Check Out!',
                            timer: 5000,
                            timerProgressBar: true,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false
                        });
                    }
                }
            }
        }

        updateDateTime();
        setInterval(updateDateTime, 1000);

        // Tampilkan notifikasi SweetAlert jika ada pesan sukses atau error
        document.addEventListener('DOMContentLoaded', function() {
            // Cek apakah ada pesan sukses atau error dari session
            @if (session('success'))
                Swal.fire({
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonColor: '#4A6FA5'
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    title: 'Gagal!',
                    text: "{{ session('error') }}",
                    icon: 'error',
                    confirmButtonColor: '#4A6FA5'
                });
            @endif
            
            // Jika hari libur, perbarui status kamera
            if (isHoliday) {
                document.getElementById('status').innerText = holidayMessage;
                document.getElementById('video').style.opacity = '0.6'; // Buat video tampak kurang jelas
            }
            
            // Update status tombol check out saat page load
            updateCheckOutButtonStatus();
        });

        // Variabel global untuk menyimpan data deskripsi wajah referensi
        let referenceDescriptor = null;

        // Face recognition code
        document.addEventListener('DOMContentLoaded', function() {
            // Load face API models
            Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
                faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
                faceapi.nets.faceRecognitionNet.loadFromUri('/models'),
                faceapi.nets.faceExpressionNet.loadFromUri('/models') // Additional for better recognition
            ]).then(() => {
                // Mulai video dan ambil foto referensi setelah model selesai diload
                startVideo();
                fetchReferencePhoto();
            }).catch((error) => {
                console.error("Error loading face models:", error);
                document.getElementById('status').innerText = 'Gagal memuat model wajah';
            });
        });

        // Fungsi untuk mengambil foto referensi dari server
        function fetchReferencePhoto() {
            // Jika hari libur, jangan ambil foto referensi
            if (isHoliday) {
                document.getElementById('status').innerText = holidayMessage;
                return;
            }
            
            // Tambahkan timestamp untuk mencegah cache
            const timestamp = new Date().getTime();

            // Reset gambar yang mungkin telah di-cache
            document.getElementById('referencePhoto').style.backgroundImage = 'none';
            document.getElementById('referencePhoto').style.display = 'none';

            fetch(`/karyawan/foto?t=${timestamp}`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Cache-Control': 'no-cache, no-store, must-revalidate',
                        'Pragma': 'no-cache',
                        'Expires': '0'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        console.log('Foto referensi berhasil diambil untuk user ID:', data.userId);

                        // Tampilkan foto referensi dengan parameter anti-cache
                        const referencePhoto = document.getElementById('referencePhoto');
                        referencePhoto.style.backgroundImage =
                        `url(data:image/jpeg;base64,${data.foto}#t=${timestamp})`;
                        referencePhoto.style.display = 'block';

                        // Siapkan image untuk face-api dengan parameter anti-cache
                        const img = new Image();
                        img.src = `data:image/jpeg;base64,${data.foto}#t=${timestamp}`;

                        // Setelah image dimuat, ekstrak deskriptor wajah
                        img.onload = async function() {
                            try {
                                // Deteksi wajah dan ekstrak descriptor
                                const detections = await faceapi.detectSingleFace(img, new faceapi
                                        .TinyFaceDetectorOptions())
                                    .withFaceLandmarks()
                                    .withFaceDescriptor();

                                if (detections) {
                                    // Simpan deskriptor referensi untuk perbandingan nanti
                                    referenceDescriptor = detections.descriptor;
                                    document.getElementById('status').innerText =
                                        'Foto referensi siap. Kamera & lokasi aktif. Siap untuk absensi.';
                                } else {
                                    document.getElementById('status').innerText =
                                        'Tidak dapat mendeteksi wajah dalam foto referensi. Silakan hubungi admin.';
                                }
                            } catch (error) {
                                console.error("Error processing reference photo:", error);
                                document.getElementById('status').innerText = 'Gagal memproses foto referensi.';
                            }
                        };

                        img.onerror = function() {
                            console.error("Error loading reference photo image");
                            document.getElementById('status').innerText = 'Gagal memuat foto referensi.';
                        };
                    } else {
                        console.log('Foto referensi tidak ditemukan:', data.message);
                        document.getElementById('status').innerText =
                            'Foto referensi tidak ditemukan. Hubungi admin untuk update foto profil.';
                    }
                })
                .catch(error => {
                    console.error("Error fetching reference photo:", error);
                    document.getElementById('status').innerText = 'Gagal mengambil foto referensi. Error: ' + error
                        .message;
                });
        }

        function startVideo() {
            const video = document.getElementById('video');

            navigator.mediaDevices.getUserMedia({
                    video: true
                })
                .then(stream => {
                    video.srcObject = stream;
                    video.onloadedmetadata = function() {
                        video.play();
                        getLocation();
                        // Mulai deteksi wajah secara real-time
                        startFaceDetection();
                    };
                })
                .catch((error) => {
                    console.error("Error accessing camera:", error);
                    document.getElementById('status').innerText = 'Gagal mengakses kamera. ' + error.message;

                    // Tampilkan dialog Sweet Alert dengan informasi error
                    Swal.fire({
                        title: 'Akses Kamera Gagal',
                        text: 'Tidak dapat mengakses kamera. Pastikan izin kamera diberikan dan tidak ada aplikasi lain yang menggunakan kamera.',
                        icon: 'error',
                        confirmButtonColor: '#4A6FA5'
                    });
                });
        }

        // Deteksi wajah secara real-time
        function startFaceDetection() {
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const displaySize = {
                width: video.width,
                height: video.height
            };

            // Jika hari libur, jangan lakukan deteksi
            if (isHoliday) {
                return;
            }

            // Match dimensi canvas dengan video
            faceapi.matchDimensions(canvas, displaySize);

            // Deteksi wajah secara berkala
            setInterval(async () => {
                if (referenceDescriptor && video.readyState === 4) {
                    try {
                        const detections = await faceapi.detectAllFaces(video, new faceapi
                                .TinyFaceDetectorOptions())
                            .withFaceLandmarks()
                            .withFaceDescriptors();

                        if (detections.length > 0) {
                            // Hanya gunakan deteksi wajah pertama jika ada beberapa
                            const detection = detections[0];

                            // Buat array FaceMatcher untuk membandingkan
                            const labeledDescriptor = new faceapi.LabeledFaceDescriptors(
                                'User', [referenceDescriptor]
                            );
                            const faceMatcher = new faceapi.FaceMatcher(labeledDescriptor,
                            0.6); // 0.6 adalah threshold (lebih rendah = lebih ketat)

                            // Periksa kecocokan
                            const match = faceMatcher.findBestMatch(detection.descriptor);

                            // Update status berdasarkan kecocokan
                            if (match.label === 'User') {
                                document.getElementById('status').innerText =
                                    'Wajah terdeteksi dan dikenali. Siap untuk absensi.';
                                document.getElementById('faceMatchOverlay').style.display = 'none';
                            } else {
                                document.getElementById('status').innerText =
                                    'Wajah terdeteksi tetapi tidak dikenali. Pastikan wajah Anda terlihat jelas.';
                                document.getElementById('faceMatchOverlay').style.display = 'flex';
                                document.getElementById('faceMatchOverlay').innerText = 'Wajah Tidak Dikenali';
                                document.getElementById('faceMatchOverlay').style.backgroundColor =
                                    'rgba(255, 0, 0, 0.5)';
                            }
                        } else {
                            document.getElementById('status').innerText =
                                'Tidak ada wajah terdeteksi. Silakan posisikan wajah Anda di depan kamera.';
                            document.getElementById('faceMatchOverlay').style.display = 'none';
                        }
                    } catch (error) {
                        console.error("Error during face detection:", error);
                    }
                }
            }, 500);
        }

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(position => {
                    document.getElementById('lokasi').value = position.coords.latitude + ',' + position.coords
                        .longitude;
                    document.getElementById('status').innerText = 'Kamera & lokasi aktif. Memuat foto referensi...';
                }, (error) => {
                    console.error("Error getting location:", error);

                    let errorMessage = 'Gagal mengakses lokasi: ';
                    switch (error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage += 'Izin ditolak.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage += 'Informasi posisi tidak tersedia.';
                            break;
                        case error.TIMEOUT:
                            errorMessage += 'Permintaan lokasi timeout.';
                            break;
                        default:
                            errorMessage += 'Error tidak diketahui.';
                    }

                    document.getElementById('status').innerText = errorMessage;

                    // Tampilkan dialog Sweet Alert dengan informasi error
                    Swal.fire({
                        title: 'Akses Lokasi Gagal',
                        text: errorMessage,
                        icon: 'error',
                        confirmButtonColor: '#4A6FA5'
                    });
                });
            } else {
                document.getElementById('status').innerText = 'Browser tidak mendukung geolocation.';
                Swal.fire({
                    title: 'Browser Tidak Mendukung',
                    text: 'Browser Anda tidak mendukung geolocation. Gunakan browser modern untuk mengakses fitur absensi.',
                    icon: 'warning',
                    confirmButtonColor: '#4A6FA5'
                });
            }
        }

        async function verifyFace() {
            const video = document.getElementById('video');

            try {
                // Deteksi wajah dan dapatkan descriptor
                const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
                    .withFaceLandmarks()
                    .withFaceDescriptors();

                if (detections.length === 0) {
                    document.getElementById('status').innerText =
                        'Tidak ada wajah terdeteksi, silakan pastikan wajah Anda terlihat jelas.';
                    return false;
                } else if (detections.length > 1) {
                    document.getElementById('status').innerText =
                        'Terdeteksi lebih dari satu wajah, pastikan hanya wajah Anda yang terlihat.';
                    return false;
                }

                if (!referenceDescriptor) {
                    document.getElementById('status').innerText =
                        'Foto referensi tidak tersedia. Silakan hubungi admin.';
                    return false;
                }

                // Buat array FaceMatcher untuk membandingkan
                const labeledDescriptor = new faceapi.LabeledFaceDescriptors(
                    'User', [referenceDescriptor]
                );
                const faceMatcher = new faceapi.FaceMatcher(labeledDescriptor,
                0.6); // 0.6 adalah threshold (lebih rendah = lebih ketat)

                // Periksa kecocokan
                const match = faceMatcher.findBestMatch(detections[0].descriptor);

                if (match.label === 'User') {
                    // Tampilkan overlay berhasil
                    document.getElementById('faceMatchOverlay').style.display = 'flex';
                    document.getElementById('faceMatchOverlay').innerText = 'Wajah Terverifikasi';
                    document.getElementById('faceMatchOverlay').style.backgroundColor = 'rgba(0, 128, 0, 0.5)';

                    // Sembunyikan overlay setelah 2 detik
                    setTimeout(() => {
                        document.getElementById('faceMatchOverlay').style.display = 'none';
                    }, 2000);

                    return true;
                } else {
                    // Tampilkan overlay gagal
                    document.getElementById('faceMatchOverlay').style.display = 'flex';
                    document.getElementById('faceMatchOverlay').innerText = 'Wajah Tidak Cocok';
                    document.getElementById('faceMatchOverlay').style.backgroundColor = 'rgba(255, 0, 0, 0.5)';

                    // Sembunyikan overlay setelah 2 detik
                    setTimeout(() => {
                        document.getElementById('faceMatchOverlay').style.display = 'none';
                    }, 2000);

                    document.getElementById('status').innerText =
                        'Verifikasi wajah gagal. Pastikan wajah Anda terlihat jelas dan cocok dengan foto referensi.';
                    return false;
                }
            } catch (error) {
                console.error("Error verifying face:", error);
                document.getElementById('status').innerText = 'Terjadi kesalahan saat verifikasi wajah: ' + error
                    .message;
                return false;
            }
        }

        async function ambilGambar(tipe) {
            // Jika hari libur, tampilkan pesan
            if (isHoliday) {
                Swal.fire({
                    title: 'Hari Libur',
                    text: holidayMessage,
                    icon: 'info',
                    confirmButtonColor: '#4A6FA5'
                });
                return;
            }
            
            // PERBAIKAN: Jika sudah check out, jangan izinkan absensi lagi
            if (statusKeluar) {
                Swal.fire({
                    title: 'Absensi Sudah Lengkap',
                    text: 'Anda sudah melakukan check in dan check out hari ini.',
                    icon: 'info',
                    confirmButtonColor: '#4A6FA5'
                });
                return;
            }
            
            document.getElementById('status').innerText = 'Mendeteksi dan memverifikasi wajah...';

            // Verifikasi wajah
            const faceVerified = await verifyFace();

            if (faceVerified) {
                const video = document.getElementById('video');
                const canvas = document.getElementById('canvas');
                const context = canvas.getContext('2d');

                // Make sure canvas dimensions match video dimensions
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;

                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                document.getElementById('image').value = canvas.toDataURL('image/jpeg');
                document.getElementById('tipe').value = tipe;

                // Set the client timestamp using the existing input field
                const now = new Date();
                const localISOTime = new Date(now.getTime() - (now.getTimezoneOffset() * 60000)).toISOString();
                document.getElementById('client_timestamp').value = localISOTime;

                // Show processing status
                document.getElementById('status').innerText = 'Memproses absensi ' + tipe + '...';

                // Log the timestamp being submitted (for debugging)
                console.log("Submitting timestamp:", now.toISOString(), "Local time:", now.toString());

                // Submit the form
                document.getElementById('absensiForm').submit();
            } else {
                // Verifikasi gagal, tampilkan pesan
                Swal.fire({
                    title: 'Verifikasi Gagal!',
                    text: 'Wajah Anda tidak dapat diverifikasi. Pastikan wajah Anda terlihat jelas dan cocok dengan profil.',
                    icon: 'error',
                    confirmButtonColor: '#4A6FA5'
                });

                document.getElementById('status').innerText = 'Verifikasi wajah gagal. Silakan coba lagi.';
            }
        }

        // Button event listeners
        document.getElementById('absenMasuk').addEventListener('click', function() {
            if (!this.disabled) {
                if (isHoliday) {
                    Swal.fire({
                        title: 'Hari Libur',
                        text: holidayMessage,
                        icon: 'info',
                        confirmButtonColor: '#4A6FA5'
                    });
                    return;
                }
                document.getElementById('status').innerText = 'Mempersiapkan absensi masuk...';
                setTimeout(() => ambilGambar('masuk'), 1000);
            }
        });

        // SIMPLIFIED: Langsung proses checkout tanpa modal
        document.getElementById('absenKeluar').addEventListener('click', function() {
            if (!this.disabled) {
                if (isHoliday) {
                    Swal.fire({
                        title: 'Hari Libur',
                        text: holidayMessage,
                        icon: 'info',
                        confirmButtonColor: '#4A6FA5'
                    });
                    return;
                }
                
                document.getElementById('status').innerText = 'Mempersiapkan absensi keluar...';
                setTimeout(() => ambilGambar('keluar'), 1000);
            }
        });
    </script>
</body>

</html>