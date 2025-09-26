<?php

// database/seeders/RoleSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Menambahkan role
        Role::firstOrCreate(['name' => 'pimpinan']);
        Role::firstOrCreate(['name' => 'hr']);
        Role::firstOrCreate(['name' => 'karyawan']);
    }
}

