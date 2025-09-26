<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Pimpinan</title>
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
    
    /* Notification Styles */
    .notification-btn {
      position: relative;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: var(--primary-color);
      color: white;
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
      border: none;
      cursor: pointer;
      transition: all 0.2s;
    }
    
    .notification-btn:hover {
      background-color: var(--primary-dark);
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
      background-color: rgba(25, 135, 84, 0.05);
    }
    
    .notification-item.unread {
      background-color: rgba(25, 135, 84, 0.1);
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
      color: #343a40;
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
    
    /* Toast styling */
    .toast-container {
      z-index: 1060;
    }
  </style>
</head>
<body>
  <div class="container-fluid p-0">
    <!-- Header -->
    <div class="row m-0 header">
      <div class="col-12 d-flex justify-content-between align-items-center p-2">
        <!-- Sidebar Toggle (Mobile only) -->
        <button class="btn btn-link d-md-none text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarCollapse" aria-controls="sidebarCollapse" aria-expanded="false" aria-label="Toggle sidebar">
          <i class="fas fa-bars"></i>
        </button>

        <!-- Logo -->
        <div class="logo">
          <a href="{{ route('karyawan.dashboard') }}">
            {{-- <img src="/image/logo redcard.jpg" alt="Logo" style="height: 40px;"> --}}
          </a>
        </div>

        <!-- Time & User -->
        <div class="d-flex align-items-center">
          <div class="me-3 header-date-time">
            <span id="current-date">Tanggal Sekarang</span>
            <span class="ms-3" id="current-time">Jam Sekarang</span>
          </div>
          
          <!-- Notification Dropdown -->
          <div class="dropdown me-3">
            <button class="notification-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="notificationDropdown">
              <i class="fas fa-bell"></i>
              <span class="notification-badge" id="notificationBadge" style="{{ $unreadCount > 0 ? '' : 'display: none;' }}">{{ $unreadCount }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end notification-dropdown" id="notificationList">
              <li><h6 class="dropdown-header">Notifikasi</h6></li>
              
              @if(isset($notifications) && count($notifications) > 0)
                @foreach($notifications as $notification)
                  <li>
                    <a href="{{ route('notification.pimpinan.read', $notification->id) }}" class="dropdown-item notification-item {{ $notification->is_read ? '' : 'unread' }}">
                      <div class="d-flex align-items-center">
                        <div class="notification-icon 
                          @if($notification->type == 'pending') notification-info
                          @elseif($notification->type == 'Disetujui') notification-approve 
                          @elseif($notification->type == 'Ditolak') notification-reject 
                          @else notification-info @endif">
                          @if($notification->type == 'pending')
                            <i class="fas fa-file-alt"></i>
                          @elseif($notification->type == 'Disetujui')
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
                <li class="text-center p-2">
                  <a href="{{ route('notification.pimpinan.read.all') }}" class="btn btn-sm btn-success">Tandai Semua Dibaca</a>
                </li>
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
          <a href="{{ route('pimpinan.dashboard') }}" class="btn sidebar-btn {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home me-2"></i> Halaman Utama
          </a>
          <a href="{{ route('pimpinan.daftarhadir') }}" class="btn sidebar-btn {{ request()->routeIs('pimpinan.daftarhadir') ? 'active' : '' }}">
            <i class="fas fa-calendar-day me-2"></i> Daftar Hadir Karyawan
          </a>
          <a href="{{ route('pimpinan.pengajuan') }}" class="btn sidebar-btn {{ request()->routeIs('pimpinan.pengajuan') ? 'active' : '' }}">
            <i class="fas fa-calendar-check me-2"></i> Daftar Pengajuan Cuti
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
        <!-- Alert for session messages -->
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
        
        <div class="welcome-box">
          <h5>Selamat Datang Pimpinan di RedCard Batam</h5>
          <p>Best printing company</p>
        </div>

        <div class="guide-box">
          <div class="guide-inner">
            <div class="guide-image">
              <img src="/storage/dokumen-izin/pdflogo.jpg" alt="Panduan" style="width: 100px; height: auto;">
            </div>
            <div>
              <h6>Panduan Lengkap Penggunaan Pimpinan</h6>
              <p>Pelajari cara menggunakan dashboard Pimpinan</p>
              <a href="https://drive.google.com/file/d/1sO1qLCnTGZvaplfFD9GBLQhMCszJs20H/view?usp=drive_link" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                <i class="fas fa-file-pdf me-1"></i> Lihat PDF Panduan
              </a>
            </div>
          </div>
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
    
    <!-- Toast untuk notifikasi baru via AJAX -->
    <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" id="newNotificationToast">
      <div class="toast-header">
        <strong class="me-auto" id="newNotificationTitle">Notifikasi Baru</strong>
        <small>Baru saja</small>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
      <div class="toast-body" id="newNotificationBody">
        Anda memiliki notifikasi baru
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    // Update waktu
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
    
    // Show toast notification if exists
    document.addEventListener('DOMContentLoaded', function() {
      const liveToast = document.getElementById('liveToast');
      if (liveToast) {
        const toast = new bootstrap.Toast(liveToast);
        toast.show();
      }
      
      // Setup CSRF token for AJAX
      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });
      
      // Get initial notifications count
      let lastNotificationCount = {{ $unreadCount }};
      
      // Check for new notifications every 30 seconds
      function checkForNewNotifications() {
        $.ajax({
          url: '{{ route("notification.pimpinan.get") }}',
          type: 'GET',
          dataType: 'json',
          success: function(data) {
            // Update badge count
            const badge = $('#notificationBadge');
            if (data.unreadCount > 0) {
              badge.text(data.unreadCount);
              badge.show();
              
              // Show toast if there are new notifications
              if (data.unreadCount > lastNotificationCount) {
                const newToast = document.getElementById('newNotificationToast');
                const toast = new bootstrap.Toast(newToast);
                
                // Update toast content if there's a new notification
                if (data.notifications.length > 0 && !data.notifications[0].is_read) {
                  $('#newNotificationTitle').text(data.notifications[0].title);
                  $('#newNotificationBody').text(data.notifications[0].message);
                }
                
                toast.show();
              }
            } else {
              badge.hide();
            }
            
            // Update notifications list
            updateNotificationsList(data.notifications);
            
            // Update last count
            lastNotificationCount = data.unreadCount;
          }
        });
      }
      
      // Update the notifications list
      function updateNotificationsList(notifications) {
        const list = $('#notificationList');
        
        // Clear existing items except header
        list.find('li:not(:first-child)').remove();
        
        if (notifications.length > 0) {
          // Add notifications
          $.each(notifications, function(i, notification) {
            let iconClass = 'notification-info';
            let iconHtml = '<i class="fas fa-info"></i>';
            
            if (notification.type === 'Disetujui') {
              iconClass = 'notification-approve';
              iconHtml = '<i class="fas fa-check"></i>';
            } else if (notification.type === 'Ditolak') {
              iconClass = 'notification-reject';
              iconHtml = '<i class="fas fa-times"></i>';
            } else if (notification.type === 'pending') {
              iconClass = 'notification-info';
              iconHtml = '<i class="fas fa-file-alt"></i>';
            }
            
            const item = `
              <li>
                <a href="/notification/pimpinan/${notification.id}/read" class="dropdown-item notification-item ${notification.is_read ? '' : 'unread'}">
                  <div class="d-flex align-items-center">
                    <div class="notification-icon ${iconClass}">
                      ${iconHtml}
                    </div>
                    <div class="ms-3">
                      <p class="notification-title">${notification.title}</p>
                      <p class="notification-message">${notification.message.length > 50 ? notification.message.substring(0, 50) + '...' : notification.message}</p>
                      <small class="notification-time">${notification.time_ago}</small>
                    </div>
                  </div>
                </a>
              </li>
            `;
            
            list.append(item);
          });
          
          // Add mark all as read button
          list.append('<li><hr class="dropdown-divider"></li>');
          list.append('<li class="text-center p-2"><a href="{{ route("notification.pimpinan.read.all") }}" class="btn btn-sm btn-success">Tandai Semua Dibaca</a></li>');
        } else {
          // Show empty state
          const emptyState = `
            <li>
              <div class="notification-empty">
                <i class="fas fa-bell-slash mb-3" style="font-size: 2rem;"></i>
                <p>Tidak ada notifikasi</p>
              </div>
            </li>
          `;
          list.append(emptyState);
        }
      }
      
      // Update notifications when dropdown is opened
      $('#notificationDropdown').on('click', function() {
        checkForNewNotifications();
      });
      
      // Check for notifications every 30 seconds
      setInterval(checkForNewNotifications, 30000);
    });
  </script>
</body>
</html>