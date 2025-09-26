<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Daftar Hadir Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
        }
        h2 {
            text-align: center;
            font-size: 14px;
            font-weight: normal;
            margin-top: 0;
            margin-bottom: 20px;
        }
        .info {
            text-align: center;
            margin-bottom: 20px;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 5px;
            text-align: center;
            font-size: 10px;
        }
        th {
            background-color: #f2f2f2;
        }
        .badge {
            display: inline-block;
            padding: 3px 5px;
            border-radius: 3px;
            color: white;
            font-size: 8px;
        }
        .badge-hadir { background-color: #27AE60; }
        .badge-terlambat { background-color: #F39C12; }
        .badge-alpha { background-color: #E74C3C; }
        .badge-Izin { background-color: #3498DB; }
        .badge-libur { background-color: #8E44AD; }
    </style>
</head>
<body>
    <h1>DAFTAR HADIR KARYAWAN</h1>
    <h2>{{ strtoupper($bulanList[$bulan]) }} {{ $tahun }}</h2>
    
    <div class="info">
        <strong>Libur Nasional:</strong> {{ $hariLiburNasional }} | 
        <strong>Hari Minggu:</strong> {{ $jumlahHariMinggu }} | 
        <strong>Total Hari Libur:</strong> {{ $totalHariLibur }}
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Hadir</th>
                <th>Terlambat</th>
                <th>Alpha</th>
                <th>Izin</th>
                <th>Libur</th>
                <th>Total Presensi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataKehadiran as $index => $data)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $data['karyawan']->nik }}</td>
                <td>{{ $data['karyawan']->nama }}</td>
                <td>{{ $data['karyawan']->jabatan->nama_jabatan ?? '-' }}</td>
                <td><span class="badge badge-hadir">{{ $data['hadir'] }}</span></td>
                <td><span class="badge badge-terlambat">{{ $data['terlambat'] }}</span></td>
                <td><span class="badge badge-alpha">{{ $data['alpha'] ?? 0 }}</span></td>
                <td><span class="badge badge-Izin">{{ $data['izin'] ?? 0 }}</span></td>
                <td><span class="badge badge-libur">{{ $data['libur'] ?? 0 }}</span></td>
                <td>{{ $data['total'] }} / {{ $data['jumlahHari'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>