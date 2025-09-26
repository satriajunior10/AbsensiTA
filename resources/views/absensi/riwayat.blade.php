@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Riwayat Absensi</h2>

    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2">Tanggal</th>
                <th class="px-4 py-2">Masuk</th>
                <th class="px-4 py-2">Keluar</th>
                <th class="px-4 py-2">Lokasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayatAbsensi as $absen)
                <tr>
                    <td class="border px-4 py-2">{{ $absen->tanggal->format('d-m-Y') }}</td>
                    <td class="border px-4 py-2">{{ $absen->jam_masuk }}</td>
                    <td class="border px-4 py-2">{{ $absen->jam_keluar }}</td>
                    <td class="border px-4 py-2">
                        {{ $absen->latitude_masuk }}, {{ $absen->longitude_masuk }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
