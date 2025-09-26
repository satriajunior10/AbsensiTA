<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Karyawan Dibuat - RedCard Absensi</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        
        .email-container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid #e9ecef;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #198754;
            padding-bottom: 25px;
            margin-bottom: 35px;
        }
        
        .header h1 {
            color: #198754;
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        
        .header .subtitle {
            color: #6c757d;
            font-size: 16px;
            margin-top: 8px;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .welcome-section h2 {
            margin: 0 0 10px 0;
            font-size: 24px;
        }
        
        .welcome-section p {
            margin: 0;
            font-size: 16px;
            opacity: 0.9;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 25px 0;
        }
        
        .info-card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            border-left: 4px solid #198754;
        }
        
        .info-card h4 {
            margin: 0 0 10px 0;
            color: #198754;
            font-size: 14px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .info-card p {
            margin: 0;
            font-size: 16px;
            font-weight: 500;
            color: #495057;
        }
        
        .credentials-section {
            background-color: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 25px;
            margin: 30px 0;
        }
        
        .credentials-section h3 {
            color: #856404;
            margin: 0 0 20px 0;
            font-size: 18px;
            display: flex;
            align-items: center;
        }
        
        .credentials-section h3::before {
            content: "🔐";
            margin-right: 10px;
        }
        
        .credential-item {
            background-color: white;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #dee2e6;
        }
        
        .credential-item:last-child {
            margin-bottom: 0;
        }
        
        .credential-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .credential-value {
            font-size: 16px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #198754;
            word-break: break-all;
        }
        
        .features-section {
            margin: 30px 0;
        }
        
        .features-section h3 {
            color: #198754;
            margin-bottom: 20px;
            font-size: 18px;
        }
        
        .features-list {
            list-style: none;
            padding: 0;
        }
        
        .features-list li {
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
        }
        
        .features-list li:last-child {
            border-bottom: none;
        }
        
        .features-list li::before {
            content: "✓";
            color: #198754;
            font-weight: bold;
            margin-right: 12px;
            background-color: #d1eddf;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        
        .warning-box {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }
        
        .warning-box h4 {
            color: #721c24;
            margin: 0 0 10px 0;
            font-size: 16px;
            display: flex;
            align-items: center;
        }
        
        .warning-box h4::before {
            content: "⚠️";
            margin-right: 10px;
        }
        
        .warning-box p {
            margin: 0;
            color: #721c24;
            font-size: 14px;
        }
        
        .action-section {
            text-align: center;
            margin: 35px 0;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            color: white;
            padding: 15px 35px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(25, 135, 84, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .footer {
            text-align: center;
            border-top: 2px solid #e9ecef;
            padding-top: 25px;
            margin-top: 35px;
            color: #6c757d;
            font-size: 14px;
        }
        
        .footer p {
            margin: 5px 0;
        }
        
        .company-info {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }
        
        @media (max-width: 600px) {
            .email-container {
                padding: 25px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .welcome-section h2 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>RedCard Absensi System</h1>
            <p class="subtitle">Sistem Absensi Karyawan</p>
        </div>

        <div class="welcome-section">
            <h2>Selamat Datang, {{ $nama }}!</h2>
            <p>Akun karyawan Anda telah berhasil dibuat</p>
        </div>

        <div class="info-grid">
            <div class="info-card">
                <h4>NIK Karyawan</h4>
                <p>{{ $nik }}</p>
            </div>
            <div class="info-card">
                <h4>Jabatan</h4>
                <p>{{ $jabatan }}</p>
            </div>
            <div class="info-card">
                <h4>Tanggal Masuk</h4>
                <p>{{ \Carbon\Carbon::parse($tanggalMasuk)->format('d F Y') }}</p>
            </div>
            <div class="info-card">
                <h4>Status</h4>
                <p>Aktif</p>
            </div>
        </div>

        <div class="credentials-section">
            <h3>Informasi Login Anda</h3>
            <div class="credential-item">
                <div class="credential-label">Email Login</div>
                <div class="credential-value">{{ $email }}</div>
            </div>
            <div class="credential-item">
                <div class="credential-label">Password</div>
                <div class="credential-value">{{ $password }}</div>
            </div>
        </div>

        <div class="warning-box">
            <h4>Penting untuk Keamanan Akun</h4>
            <p>Harap simpan informasi login ini dengan aman dan segera ubah password Anda setelah login pertama kali. Jangan bagikan informasi ini kepada orang lain.</p>
        </div>

        <div class="features-section">
            <h3>Apa yang bisa Anda lakukan dengan akun ini?</h3>
            <ul class="features-list">
                <li>Melakukan absensi masuk dan keluar harian</li>
                <li>Melihat riwayat kehadiran dan jam kerja</li>
                <li>Mengajukan permohonan cuti atau izin</li>
                <li>Memantau status permohonan cuti</li>
                <li>Mengakses profil dan informasi pribadi</li>
            </ul>
        </div>

       {{--  <div class="action-section">
            <a href="{{ url('/login') }}" class="btn-login">Login ke Sistem Sekarang</a>
        </div> --}}

        <div class="footer">
            <div class="company-info">
                <p><strong>RedCard Absensi System</strong></p>
                <p>Email ini dikirim secara otomatis dari sistem absensi.</p>
                <p>Jika Anda memiliki pertanyaan, silakan hubungi tim HR atau administrator sistem.</p>
            </div>
            <p style="margin-top: 20px;">&copy; {{ date('Y') }} RedCard Absensi System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>