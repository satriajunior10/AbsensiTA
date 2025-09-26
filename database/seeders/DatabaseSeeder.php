<?php

// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Panggil RoleSeeder
        $this->call([
            RoleSeeder::class,
        ]);
    }
}
