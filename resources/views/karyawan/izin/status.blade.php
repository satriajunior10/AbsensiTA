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



        <!-- Main Content -->
        <div id="mainContent" class="col p-0 main-content">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="alert alert-success mx-3 mt-3">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger mx-3 mt-3">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Table Content -->
            <div class="table-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1></i>Status Pengajuan Izin</h1>
                    <a href="{{ route('izin.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Ajukan Izin Baru
                    </a>
                </div>

                @if($izins->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-file-medical" style="font-size: 4rem; color: #ccc;"></i>
                        <h4 class="mt-3 text-muted">Belum Ada Pengajuan Izin</h4>
                        <p class="text-muted">Anda belum mengajukan izin atau status izin Anda kosong.</p>
                        <a href="{{ route('izin.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Ajukan Izin Sekarang
                        </a>
                    </div>
                @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Jenis Izin</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Status</th>
                                <th>Alasan Izin</th>
                                <th>Dokumen</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($izins as $index => $izin)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ ucfirst($izin->jenis_izin) }}
                                        </span>
                                    </td>
                                    <td>{{ $izin->tanggal_mulai_formatted }}</td>
                                    <td>{{ $izin->tanggal_selesai_formatted }}</td>
                                    <td>
                                        @if($izin->status == 'pending')
                                            <span class="status-badge status-pending">
                                                <i class="fas fa-clock me-1"></i>{{ $izin->status_text }}
                                            </span>
                                        @elseif($izin->status == 'Disetujui')
                                            <span class="status-badge status-approved">
                                                <i class="fas fa-check me-1"></i>{{ $izin->status_text }}
                                            </span>
                                        @elseif($izin->status == 'Ditolak')
                                            <span class="status-badge status-rejected">
                                                <i class="fas fa-times me-1"></i>{{ $izin->status_text }}
                                            </span>
                                        @else
                                            <span class="status-badge status-cancelled">
                                                <i class="fas fa-ban me-1"></i>{{ $izin->status_text }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="max-width: 200px; overflow: hidden;">
                                            {{ Str::limit($izin->alasan_izin, 50) }}
                                            @if(strlen($izin->alasan_izin) > 50)
                                                <button class="btn btn-link btn-sm p-0" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#detailModal{{ $izin->id }}">
                                                    Selengkapnya...
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($izin->foto)
                                            <button class="btn btn-info btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#documentModal{{ $izin->id }}">
                                                <i class="fas fa-eye me-1"></i>Lihat
                                            </button>
                                        @else
                                            <span class="text-muted">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($izin->status == 'pending')
                                            <form action="{{ route('izin.cancel', $izin->id) }}" method="POST" 
                                                  onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan izin ini?')"
                                                  style="display: inline;">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-warning btn-cancel">
                                                    <i class="fas fa-times me-1"></i>Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Modal Detail Alasan -->
                                <div class="modal fade" id="detailModal{{ $izin->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Alasan Izin</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Jenis Izin:</strong> {{ ucfirst($izin->jenis_izin) }}</p>
                                                <p><strong>Tanggal:</strong> {{ $izin->tanggal_mulai_formatted }} - {{ $izin->tanggal_selesai_formatted }}</p>
                                                <p><strong>Alasan:</strong></p>
                                                <div class="border p-3 bg-light rounded">
                                                    {{ $izin->alasan_izin }}
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Document -->
                                @if($izin->foto)
                                <div class="modal fade" id="documentModal{{ $izin->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Dokumen Pendukung</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                @php
                                                    $fileExtension = pathinfo($izin->foto, PATHINFO_EXTENSION);
                                                @endphp
                                                
                                                @if(in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']))
                                                    <img src="{{ asset('storage/' . $izin->foto) }}" 
                                                         class="img-fluid" 
                                                         alt="Dokumen Pendukung"
                                                         style="max-height: 500px;">
                                                @elseif(strtolower($fileExtension) == 'pdf')
                                                    <div class="alert alert-info">
                                                        <i class="fas fa-file-pdf fa-3x mb-3"></i>
                                                        <p>File PDF tidak dapat ditampilkan dalam preview.</p>
                                                        <a href="{{ asset('storage/' . $izin->foto) }}" 
                                                           target="_blank" 
                                                           class="btn btn-primary">
                                                            <i class="fas fa-external-link-alt me-2"></i>Buka PDF
                                                        </a>
                                                    </div>
                                                @else
                                                    <div class="alert alert-warning">
                                                        <i class="fas fa-file fa-3x mb-3"></i>
                                                        <p>Format file tidak dapat ditampilkan dalam preview.</p>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <a href="{{ asset('storage/' . $izin->foto) }}" 
                                                   download 
                                                   class="btn btn-success">
                                                    <i class="fas fa-download me-2"></i>Download
                                                </a>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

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
    </script>
</body>
</html>