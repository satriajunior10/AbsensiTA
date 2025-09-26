<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Pimpinan - Pengajuan Izin</title>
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
    .table-box {
      background-color: var(--box-bg);
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    
    /* File viewer styles */
    .file-link {
      color: var(--primary-color);
      text-decoration: none;
      cursor: pointer;
    }
    .file-link:hover {
      color: var(--primary-dark);
      text-decoration: underline;
    }
    .file-icon {
      margin-right: 5px;
    }
    
    /* Enhanced Modal styles */
    .modal-dialog-xl {
      max-width: 95%;
      width: 95%;
      height: 90vh;
    }
    
    .modal-content {
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    
    .modal-body {
      flex: 1;
      padding: 0;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }
    
    /* Preview container styles */
    #filePreviewContainer {
      flex: 1;
      overflow: auto;
      background: #f8f9fa;
      border: 1px solid #dee2e6;
      border-radius: 0.375rem;
      position: relative;
    }
    
    /* Image preview styles */
    .image-preview {
      max-width: 100%;
      height: auto;
      display: block;
      margin: 0 auto;
      cursor: zoom-in;
      transition: transform 0.3s ease;
    }
    
    .image-preview.zoomed {
      cursor: zoom-out;
      transform: scale(1.5);
    }
    
    /* PDF viewer styles */
    .pdf-viewer {
      width: 100%;
      height: 100%;
      border: none;
      min-height: 600px;
    }
    
    /* Excel/Document viewer styles */
    .document-viewer {
      width: 100%;
      height: 100%;
      border: none;
      min-height: 600px;
    }
    
    /* File info styles */
    .file-info {
      padding: 20px;
      text-align: center;
      background: white;
      border-radius: 0.375rem;
      margin: 20px;
    }
    
    .file-info .file-icon-large {
      font-size: 4rem;
      color: var(--primary-color);
      margin-bottom: 1rem;
    }
    
    /* Loading styles */
    .loading-preview {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 400px;
    }
    
    .spinner-border-custom {
      width: 3rem;
      height: 3rem;
    }
    
    /* Action buttons */
    .action-buttons {
      display: flex;
      gap: 5px;
      flex-wrap: wrap;
    }
    .action-buttons .btn {
      margin: 2px 0;
    }
    
    /* Table responsive improvements */
    .table-responsive {
      overflow-x: auto;
    }
    
    /* Zoom controls */
    .zoom-controls {
      position: absolute;
      top: 10px;
      right: 10px;
      z-index: 1000;
      background: rgba(0,0,0,0.7);
      border-radius: 0.375rem;
      padding: 5px;
    }
    
    .zoom-controls .btn {
      margin: 0 2px;
      padding: 5px 10px;
      font-size: 0.8rem;
    }
    
    @media (max-width: 768px) {
      .action-buttons {
        flex-direction: column;
      }
      .action-buttons .btn {
        width: 100%;
        margin: 2px 0;
      }
      
      .modal-dialog-xl {
        max-width: 98%;
        width: 98%;
        height: 95vh;
        margin: 1rem auto;
      }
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
          <a href="{{ route('pimpinan.dashboard') }}">
            {{-- <img src="/image/logo redcard.jpg" alt="Logo" style="height: 40px;"> --}}
          </a>
        </div>
        <div class="d-flex align-items-center">
          <div class="me-3 header-date-time">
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
            <h4>RedCard Batam</h4>
          </div>

          <!-- Navigation Menu -->
          <a href="{{ route('pimpinan.dashboard') }}" class="btn sidebar-btn {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home me-2"></i> Halaman Utama
          </a>
          <a href="{{ route('pimpinan.daftarhadir') }}" class="btn sidebar-btn {{ request()->routeIs('pimpinan.daftarhadir') ? 'active' : '' }}">
            <i class="fas fa-calendar-day me-2"></i> Daftar Hadir Karyawan
          </a>
          <a href="{{ route('pimpinan.pengajuan') }}" class="btn sidebar-btn {{ request()->routeIs('pimpinan.pengajuan') ? 'active' : '' }}">
            <i class="fas fa-calendar-check me-2"></i> Daftar Pengajuan Izin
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
        <div class="welcome-box">
          <h5>Selamat Datang Pimpinan di RedCard Batam</h5>
          <p>Best printing company</p>
        </div>

        <div class="table-box">
          <h4 class="mb-3">Daftar Pengajuan Izin</h4>

          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Karyawan</th>
                  <th>Jenis Izin</th>
                  <th>Tanggal Mulai</th>
                  <th>Tanggal Selesai</th>
                  <th>Jumlah Hari</th>
                  <th>Alasan Izin</th>
                  <th>Dokumen</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($izinRequests as $index => $izin)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $izin->karyawan->nama ?? $izin->karyawan->nama_lengkap ?? 'N/A' }}</td>
                    <td>
                      <span class="badge bg-info">{{ ucfirst($izin->jenis_izin) }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d-m-Y') }}</td>
                    <td>
                      <span class="badge bg-secondary">{{ $izin->jumlah_hari }} hari</span>
                    </td>
                    <td>
                      <div style="max-width: 200px; white-space: normal;">
                        {{ $izin->alasan_izin }}
                      </div>
                    </td>
                    <td>
                      @if($izin->foto)
                        @php
                          $fileExtension = pathinfo($izin->foto, PATHINFO_EXTENSION);
                          $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']);
                          $isPdf = strtolower($fileExtension) === 'pdf';
                          $isExcel = in_array(strtolower($fileExtension), ['xlsx', 'xls']);
                          $isDoc = in_array(strtolower($fileExtension), ['doc', 'docx']);
                        @endphp
                        
                        <a href="#" class="file-link" onclick="showFileModal('{{ asset('storage/'.$izin->foto) }}', '{{ $fileExtension }}', '{{ $izin->karyawan->nama ?? $izin->karyawan->nama_lengkap ?? 'Karyawan' }} - {{ $izin->jenis_izin }}')">
                          @if($isImage)
                            <i class="fas fa-image file-icon"></i>
                          @elseif($isPdf)
                            <i class="fas fa-file-pdf file-icon"></i>
                          @elseif($isExcel)
                            <i class="fas fa-file-excel file-icon"></i>
                          @elseif($isDoc)
                            <i class="fas fa-file-word file-icon"></i>
                          @else
                            <i class="fas fa-file file-icon"></i>
                          @endif
                          Lihat File
                        </a>
                      @else
                        <span class="text-muted">
                          <i class="fas fa-minus"></i> Tidak ada
                        </span>
                      @endif
                    </td>
                    <td>
                      @if ($izin->status == 'Disetujui')
                        <span class="badge bg-success">Disetujui</span>
                      @elseif ($izin->status == 'Ditolak')
                        <span class="badge bg-danger">Ditolak</span>
                      @else
                        <span class="badge bg-warning">Menunggu</span>
                      @endif
                    </td>
                    <td>
                      @if ($izin->status == 'pending')
                        <div class="action-buttons">
                          <a href="{{ route('pimpinan.izin.approve', $izin->id) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-check"></i> Setujui
                          </a>
                          <a href="{{ route('pimpinan.izin.reject', $izin->id) }}" class="btn btn-danger btn-sm">
                            <i class="fas fa-times"></i> Tolak
                          </a>
                        </div>
                      @else
                        <span class="text-muted">
                          <i class="fas fa-check-circle"></i> Selesai
                        </span>
                      @endif
                    </td>
                  </tr>
                @endforeach
                
                @if($izinRequests->isEmpty())
                  <tr>
                    <td colspan="10" class="text-center py-4">
                      <i class="fas fa-inbox text-muted" style="font-size: 2rem;"></i>
                      <p class="text-muted mt-2">Belum ada pengajuan izin</p>
                    </td>
                  </tr>
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Enhanced File Preview Modal -->
  <div class="modal fade" id="fileModal" tabindex="-1" aria-labelledby="fileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="fileModalLabel">Preview Dokumen</h5>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="toggleFullscreen()">
              <i class="fas fa-expand"></i> Fullscreen
            </button>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
        </div>
        <div class="modal-body">
          <div id="filePreviewContainer">
            <!-- File preview will be loaded here -->
          </div>
        </div>
        <div class="modal-footer">
          <a id="downloadBtn" href="#" class="btn btn-primary" download>
            <i class="fas fa-download"></i> Download
          </a>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Update time function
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

    // Enhanced file preview function
    function showFileModal(fileUrl, fileExtension, title) {
      const modal = new bootstrap.Modal(document.getElementById('fileModal'));
      const previewContainer = document.getElementById('filePreviewContainer');
      const modalTitle = document.getElementById('fileModalLabel');
      const downloadBtn = document.getElementById('downloadBtn');
      
      // Set title and download link
      modalTitle.textContent = `Preview Dokumen - ${title}`;
      downloadBtn.href = fileUrl;
      
      // Show loading initially
      previewContainer.innerHTML = `
        <div class="loading-preview">
          <div class="text-center">
            <div class="spinner-border spinner-border-custom text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Memuat file...</p>
          </div>
        </div>
      `;
      
      // Show modal immediately
      modal.show();
      
      // Determine file type and load appropriate preview
      const ext = fileExtension.toLowerCase();
      
      if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'].includes(ext)) {
        loadImagePreview(fileUrl, previewContainer);
      } else if (ext === 'pdf') {
        loadPdfPreview(fileUrl, previewContainer);
      } else if (['xlsx', 'xls'].includes(ext)) {
        loadExcelPreview(fileUrl, previewContainer, ext);
      } else if (['doc', 'docx'].includes(ext)) {
        loadDocumentPreview(fileUrl, previewContainer, ext);
      } else {
        loadGenericPreview(fileUrl, previewContainer, ext);
      }
    }

    // Load image preview with zoom functionality
    function loadImagePreview(fileUrl, container) {
      const img = new Image();
      img.onload = function() {
        container.innerHTML = `
          <div class="zoom-controls">
            <button class="btn btn-sm btn-light" onclick="zoomImage('in')">
              <i class="fas fa-search-plus"></i>
            </button>
            <button class="btn btn-sm btn-light" onclick="zoomImage('out')">
              <i class="fas fa-search-minus"></i>
            </button>
            <button class="btn btn-sm btn-light" onclick="resetZoom()">
              <i class="fas fa-compress"></i>
            </button>
          </div>
          <div style="overflow: auto; height: 100%; padding: 10px;">
            <img src="${fileUrl}" class="image-preview" id="previewImage" alt="Preview" onclick="toggleImageZoom()">
          </div>
        `;
      };
      img.onerror = function() {
        container.innerHTML = `
          <div class="file-info">
            <i class="fas fa-exclamation-triangle file-icon-large text-warning"></i>
            <h5>Gagal Memuat Gambar</h5>
            <p>File gambar tidak dapat ditampilkan.</p>
            <a href="${fileUrl}" target="_blank" class="btn btn-primary">
              <i class="fas fa-external-link-alt"></i> Buka di Tab Baru
            </a>
          </div>
        `;
      };
      img.src = fileUrl;
    }

    // Load PDF preview
    function loadPdfPreview(fileUrl, container) {
      container.innerHTML = `
        <iframe src="${fileUrl}#toolbar=1&navpanes=1&scrollbar=1&view=FitH" class="pdf-viewer" title="PDF Preview">
          <div class="file-info">
            <i class="fas fa-file-pdf file-icon-large text-danger"></i>
            <h5>PDF Preview Tidak Tersedia</h5>
            <p>Browser Anda tidak mendukung preview PDF.</p>
            <a href="${fileUrl}" target="_blank" class="btn btn-primary">
              <i class="fas fa-external-link-alt"></i> Buka PDF
            </a>
          </div>
        </iframe>
      `;
    }

    // Load Excel preview using Google Docs Viewer
    function loadExcelPreview(fileUrl, container, ext) {
      const viewerUrl = `https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(fileUrl)}`;
      
      container.innerHTML = `
        <iframe src="${viewerUrl}" class="document-viewer" title="Excel Preview">
          <div class="file-info">
            <i class="fas fa-file-excel file-icon-large text-success"></i>
            <h5>Excel Preview</h5>
            <p>Jika preview tidak muncul, klik tombol di bawah untuk membuka file.</p>
            <a href="${fileUrl}" target="_blank" class="btn btn-success">
              <i class="fas fa-external-link-alt"></i> Buka Excel
            </a>
            <a href="https://docs.google.com/viewer?url=${encodeURIComponent(fileUrl)}" target="_blank" class="btn btn-primary ms-2">
              <i class="fas fa-eye"></i> Lihat di Google Viewer
            </a>
          </div>
        </iframe>
      `;
      
      // Fallback if Office viewer fails
      setTimeout(() => {
        const iframe = container.querySelector('iframe');
        if (iframe) {
          iframe.onload = function() {
            // Check if iframe loaded successfully
            try {
              if (iframe.contentDocument === null) {
                loadGenericPreview(fileUrl, container, ext);
              }
            } catch (e) {
              // Cross-origin, assume it loaded
            }
          };
          iframe.onerror = function() {
            loadGenericPreview(fileUrl, container, ext);
          };
        }
      }, 100);
    }

    // Load Word document preview
    function loadDocumentPreview(fileUrl, container, ext) {
      const viewerUrl = `https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(fileUrl)}`;
      
      container.innerHTML = `
        <iframe src="${viewerUrl}" class="document-viewer" title="Document Preview">
          <div class="file-info">
            <i class="fas fa-file-word file-icon-large text-primary"></i>
            <h5>Document Preview</h5>
            <p>Jika preview tidak muncul, klik tombol di bawah untuk membuka file.</p>
            <a href="${fileUrl}" target="_blank" class="btn btn-primary">
              <i class="fas fa-external-link-alt"></i> Buka Document
            </a>
            <a href="https://docs.google.com/viewer?url=${encodeURIComponent(fileUrl)}" target="_blank" class="btn btn-success ms-2">
              <i class="fas fa-eye"></i> Lihat di Google Viewer
            </a>
          </div>
        </iframe>
      `;
    }

    // Load generic file preview
    function loadGenericPreview(fileUrl, container, ext) {
      const fileIcons = {
        'txt': 'fas fa-file-alt',
        'csv': 'fas fa-file-csv',
        'zip': 'fas fa-file-archive',
        'rar': 'fas fa-file-archive',
        'mp4': 'fas fa-file-video',
        'mp3': 'fas fa-file-audio',
        'default': 'fas fa-file'
      };
      
      const icon = fileIcons[ext] || fileIcons['default'];
      
      container.innerHTML = `
        <div class="file-info">
          <i class="${icon} file-icon-large"></i>
          <h5>File ${ext.toUpperCase()}</h5>
          <p>File ini tidak dapat di-preview di browser. Silakan download untuk melihat isinya.</p>
          <div class="d-flex gap-2 justify-content-center">
            <a href="${fileUrl}" target="_blank" class="btn btn-primary">
              <i class="fas fa-external-link-alt"></i> Buka File
            </a>
            <a href="https://docs.google.com/viewer?url=${encodeURIComponent(fileUrl)}" target="_blank" class="btn btn-info">
              <i class="fas fa-eye"></i> Coba Google Viewer
            </a>
          </div>
        </div>
      `;
    }

    // Image zoom functions
    let currentZoom = 1;
    
    function zoomImage(direction) {
      const img = document.getElementById('previewImage');
      if (!img) return;
      
      if (direction === 'in') {
        currentZoom = Math.min(currentZoom * 1.2, 5);
      } else {
        currentZoom = Math.max(currentZoom / 1.2, 0.5);
      }
      
      img.style.transform = `scale(${currentZoom})`;
    }
    
    function resetZoom() {
      const img = document.getElementById('previewImage');
      if (!img) return;
      
      currentZoom = 1;
      img.style.transform = 'scale(1)';
      img.classList.remove('zoomed');
    }
    
    function toggleImageZoom() {
      const img = document.getElementById('previewImage');
      if (!img) return;
      
      if (img.classList.contains('zoomed')) {
        resetZoom();
      } else {
        currentZoom = 1.5;
        img.style.transform = 'scale(1.5)';
        img.classList.add('zoomed');
      }
    }

    // Fullscreen toggle
    function toggleFullscreen() {
      const modal = document.getElementById('fileModal');
      if (!document.fullscreenElement) {
        modal.requestFullscreen().catch(err => {
          console.log(`Error attempting to enable fullscreen: ${err.message}`);
        });
      } else {
        document.exitFullscreen();
      }
    }

    // Handle modal close events
    document.getElementById('fileModal').addEventListener('hidden.bs.modal', function () {
      document.getElementById('filePreviewContainer').innerHTML = '';
      currentZoom = 1;
      
      // Exit fullscreen if active
      if (document.fullscreenElement) {
        document.exitFullscreen();
      }
    });

    // Add confirmation for approval/rejection actions
    document.addEventListener('click', function(e) {
      if (e.target.closest('.btn-success')) {
        if (!confirm('Apakah Anda yakin ingin menyetujui pengajuan izin ini?')) {
          e.preventDefault();
        }
      }
      if (e.target.closest('.btn-danger')) {
        if (!confirm('Apakah Anda yakin ingin menolak pengajuan izin ini?')) {
          e.preventDefault();
        }
      }
    });

    // Handle keyboard shortcuts in modal
    document.addEventListener('keydown', function(e) {
      const modal = document.getElementById('fileModal');
      if (modal.classList.contains('show')) {
        switch(e.key) {
          case 'Escape':
            bootstrap.Modal.getInstance(modal).hide();
            break;
          case '+':
          case '=':
            e.preventDefault();
            zoomImage('in');
            break;
          case '-':
            e.preventDefault();
            zoomImage('out');
            break;
          case '0':
            e.preventDefault();
            resetZoom();
            break;
          case 'F11':
            e.preventDefault();
            toggleFullscreen();
            break;
        }
      }
    });
  </script>
</body>
</html>