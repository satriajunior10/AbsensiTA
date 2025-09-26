<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengajuan Izin - RedCard Batam</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

        /* Form Card Styles */
        .izin-card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            background-color: white;
            transition: all 0.3s;
        }

        .izin-card:hover {
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }

        .izin-card .card-header {
            border-radius: 10px 10px 0 0;
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            padding: 12px 20px;
        }

        .izin-card .card-body {
            padding: 20px;
        }
        
        .alert-info-custom {
            background-color: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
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

        /* Content Container */
        .content-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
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
            
            .content-container {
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
            
            .content-container {
                margin: 10px;
                padding: 10px;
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
            .izin-card .card-body {
                padding: 15px;
            }
            .btn {
                width: 100%;
                margin-top: 10px;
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
            <div class="card status-card">
                <div class="card-header">
                    <i class="fas fa-list me-2"></i>Status Pengajuan Pulang Awal
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-0">Riwayat Pengajuan Pulang Awal</h6>
                            <small class="text-muted">{{ $karyawan->nama_lengkap ?? Auth::user()->name }}</small>
                        </div>
                        <a href="{{ route('pulangawal.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-2"></i>Ajukan Baru
                        </a>
                    </div>
                    
                    @if($pengajuanPulangAwal->count() > 0)
                        @foreach($pengajuanPulangAwal as $pengajuan)
                            <div class="timeline-item {{ strtolower($pengajuan->status == 'Disetujui' ? 'approved' : ($pengajuan->status == 'Ditolak' ? 'rejected' : 'pending')) }}">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="fas fa-clock me-2"></i>
                                            {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d M Y') }}
                                        </h6>
                                        <small class="text-muted">
                                            Diajukan {{ \Carbon\Carbon::parse($pengajuan->created_at)->diffForHumans() }}
                                        </small>
                                    </div>
                                    <span class="status-badge status-{{ $pengajuan->status == 'Disetujui' ? 'approved' : ($pengajuan->status == 'Ditolak' ? 'rejected' : 'pending') }}">
                                        @if($pengajuan->status == 'Disetujui')
                                            <i class="fas fa-check me-1"></i>Disetujui
                                        @elseif($pengajuan->status == 'Ditolak')
                                            <i class="fas fa-times me-1"></i>Ditolak
                                        @else
                                            <i class="fas fa-clock me-1"></i>Menunggu
                                        @endif
                                    </span>
                                </div>
                                
                                <div class="mb-2">
                                    <strong>Alasan:</strong>
                                    <p class="mb-0">{{ $pengajuan->alasan_cuti }}</p>
                                </div>
                                
                                @if($pengajuan->status != 'pending')
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Diproses {{ \Carbon\Carbon::parse($pengajuan->updated_at)->diffForHumans() }}
                                        </small>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="fas fa-clock"></i>
                            <h5>Belum Ada Pengajuan</h5>
                            <p>Anda belum pernah mengajukan pulang awal.</p>
                            <a href="{{ route('pulangawal.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Ajukan Pulang Awal
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Jam & Sidebar Toggle JS -->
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
    setInterval(updateDateTime, 1000);
    updateDateTime();
</script>
</body>
</html>