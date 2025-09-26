<table>
    <thead>
        <tr>
            <th colspan="10">DAFTAR HADIR KARYAWAN - {{ strtoupper($bulanList[$bulan]) }} {{ $tahun }}</th>
        </tr>
        <tr>
            <th colspan="10">Jumlah Hari Libur Nasional: {{ $hariLiburNasional }}, Jumlah Hari Minggu: {{ $jumlahHariMinggu }}, Total Hari Libur: {{ $totalHariLibur }}</th>
        </tr>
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
            <td>{{ $data['hadir'] }}</td>
            <td>{{ $data['terlambat'] }}</td>
            <td>{{ $data['alpha'] ?? 0 }}</td>
            <td>{{ $data['izin'] ?? 0 }}</td>
            <td>{{ $data['libur'] ?? 0 }}</td>
            <td>{{ $data['total'] }} / {{ $data['jumlahHari'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>