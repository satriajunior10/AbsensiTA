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
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            white-space: nowrap;
        }
        .sidebar-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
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
        .welcome-banner {
            border-bottom: 1px solid var(--secondary-color);
            background-color: var(--welcome-bg);
        }
        .employee-card {
            border: 1px solid var(--secondary-color);
            border-radius: 10px;
            margin: 15px;
            background-color: var(--card-bg);
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        .attendance-section {
            border: 1px solid var(--secondary-color);
            border-radius: 8px;
            background-color: white;
        }
        .action-btn {
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.2s;
        }
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .logo {
            font-weight: bold;
            color: var(--primary-dark);
            font-size: 1.2rem;
        }
        .user-circle {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .toggle-sidebar {
            display: none;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 5px 10px;
            margin-right: 10px;
        }

        /* Table styles */
        .table-container {
            margin-top: 20px;
            padding: 15px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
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
                padding-top: 20px;
            }
            .sidebar-collapsed {
                left: -250px; /* Start hidden */
            }
            .main-content {
                width: 100%;
            }
        }
        
        @media (max-width: 767.98px) {
            .header-date-time {
                display: none;
            }
            .table-container {
                padding: 10px;
                overflow-x: auto;
            }
            .table {
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 575.98px) {
            .welcome-banner h5 {
                font-size: 1rem;
            }
            .welcome-banner small {
                font-size: 0.75rem;
            }
            .table-container h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <!-- Header Row -->
        <div class="row m-0 header">
            <div class="col-12 d-flex justify-content-between align-items-center p-2">
                <!-- Kiri: Tombol Sidebar & Logo -->
                <div class="d-flex align-items-center">
                    <button id="sidebarToggle" class="toggle-sidebar me-2">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="logo">
                        <a href="/dashboard">
                            <img src="/image/logo redcard.jpg" alt="Logo" style="height: 40px;">
                        </a>
                    </div>
                </div>

                <!-- Kanan: Tanggal, Jam, dan Ikon User -->
                <div class="d-flex align-items-center">
                    <div class="me-3 header-date-time">
                        <span id="current-date">Tanggal Sekarang</span>
                        <span class="ms-3" id="current-time">Jam Sekarang</span>
                    </div>
                   {{--  <div class="user-circle" style="width: 40px; height: 40px; border-radius: 50%; background-color: #ccc;"></div> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="row m-0">
        <!-- Left Navigation Sidebar -->
        <div id="sidebar" class="col-auto p-0 sidebar" style="min-height: calc(100vh - 56px);">
            <div class="d-flex flex-column p-3">
                <a href="{{ route('karyawan.dashboard') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('karyawan.dashboard') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-home me-2"></i> Halaman Utama
                </a>
                <a href="{{ route('presensi.riwayat') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('presensi.riwayat') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-history me-2"></i> Riwayat Absensi
                </a>
                {{-- <a href="{{ route('cuti.create') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('cuti.create') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-calendar-plus me-2"></i> Pegajuan Cuti
                </a> --}}
                <a href="{{ route('cuti.status') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('cuti.status') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-tasks me-2"></i> Status Pengajuan Cuti
                </a>
                <a href="{{ route('izin.create') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('izin.create') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-calendar-plus me-2"></i> Ajukan Izin
                </a>
                <a href="{{ route('pulangawal.create') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('pulangawal.create') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-clock me-2"></i> Form Pulang Awal
                </a>
                <a href="{{ route('profile') }}" class="btn sidebar-btn text-white"
                    style="background-color: {{ request()->routeIs('profile') ? 'var(--primary-dark)' : 'var(--primary-color)' }};">
                    <i class="fas fa-user me-2"></i> Profile Saya
                </a>
                <a href="{{ route('logout') }}" class="btn sidebar-btn text-white"
                    style="background-color: var(--primary-color);"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Keluar
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                {{-- <a href="{{ route('bantuan') }}" class="btn sidebar-btn text-white" style="background-color: {{ request()->routeIs('bantuan') ? 'var(--primary-dark)' : 'var(--primary-color)' }};"> --}}
                {{-- <i class="fas fa-question-circle me-2"></i> Bantuan
                </a> --}}
            </div>
        </div>

        <!-- Main Content -->
        <div id="mainContent" class="col p-0 main-content">
            <!-- Table Content - Keeping original -->
            <div class="table-container">
                <h1>Status Pengajuan Cuti</h1>
                @if($cutis->isEmpty())
                    <p>Anda belum mengajukan cuti atau status cuti Anda kosong.</p>
                @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Karyawan</th>
                                <th>Jenis Cuti</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Status</th>
                                <th>Alasan Cuti</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cutis as $cuti)
                                <tr>
                                    <td>{{ $cuti->id }}</td>
                                    <td>{{ $cuti->karyawan->nama }}</td>
                                    <td>{{ $cuti->jenis_cuti }}</td>
                                    <td>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d/m/Y') }}</td>
                                    <td>{{ $cuti->status }}</td>
                                    <td>{{ $cuti->alasan_cuti }}</td>
                                </tr>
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