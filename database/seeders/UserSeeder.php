<?php

// database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Karyawan;
use App\Models\Jabatan;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Menambahkan Jabatan dengan gaji pokok
        $supervisor = Jabatan::firstOrCreate([
            'nama_jabatan' => 'Supervisor',
            'gaji_pokok' => 5000000, // Gaji pokok untuk Supervisor
        ]);

        $hr = Jabatan::firstOrCreate([
            'nama_jabatan' => 'HR',
            'gaji_pokok' => 6000000, // Gaji pokok untuk HR
        ]);

        $pimpinan = Jabatan::firstOrCreate([
            'nama_jabatan' => 'Pimpinan',
            'gaji_pokok' => 10000000, // Gaji pokok untuk Pimpinan
        ]);
        $desainer = Jabatan::firstOrCreate([
            'nama_jabatan' => 'Desainer',
            'gaji_pokok' => 10000000, // Gaji pokok untuk Pimpinan
        ]);
        $finance = Jabatan::firstOrCreate([
            'nama_jabatan' => 'Finance',
            'gaji_pokok' => 10000000, // Gaji pokok untuk Pimpinan
        ]);
        $marketing = Jabatan::firstOrCreate([
            'nama_jabatan' => 'Marketing',
            'gaji_pokok' => 10000000, // Gaji pokok untuk Pimpinan
        ]);
        $security = Jabatan::firstOrCreate([
            'nama_jabatan' => 'Security',
            'gaji_pokok' => 10000000, // Gaji pokok untuk Pimpinan
        ]);
        $packing = Jabatan::firstOrCreate([
            'nama_jabatan' => 'Packing',
            'gaji_pokok' => 10000000, // Gaji pokok untuk Pimpinan
        ]);
        $frontoffice = Jabatan::firstOrCreate([
            'nama_jabatan' => 'Front Office',
            'gaji_pokok' => 10000000, // Gaji pokok untuk Pimpinan
        ]);

        // Membuat User Pimpinan jika belum ada
        $pimpinanUser = User::firstOrCreate([
            'email' => 'pimpinanaN@example.com',
        ], [
            'name' => 'Pimpinan User',
            'password' => bcrypt('password123'),
        ]);
        $pimpinanUser->assignRole('pimpinan');

        // Menambahkan data Pimpinan ke tabel Karyawan
        Karyawan::firstOrCreate([
            'user_id' => $pimpinanUser->id,
            'nik' => '123456789660',
        ], [
            'nama' => 'Pimpinan User',
            'alamat' => 'Alamat Pimpinan',
            'no_hp' => '0812345676890',
            'tanggal_masuk' => now(),
            'jabatan_id' => $pimpinan->id,
        ]);

        // Membuat User Bagas jika belum ada
        $bagas = User::firstOrCreate([
            'email' => 'bagas@example.com',
        ], [
            'name' => 'Bagas',
            'password' => bcrypt('password123'),
        ]);
        $bagas->assignRole('hr');

        // Menambahkan data Bagas ke tabel Karyawan
        Karyawan::firstOrCreate([
            'user_id' => $bagas->id,
            'nik' => '22344567',
        ], [
            'nama' => 'Bagas',
            'alamat' => 'Alamat Bagas',
            'no_hp' => '082987654321',
            'tanggal_masuk' => now(),
            'jabatan_id' => $hr->id,
        ]);

    }
}
