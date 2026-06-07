<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * A class defines the database seeder
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CountriesTableSeeder::class);
        $this->call(UserTableSeeder::class);
        $this->call(RolesAndPermissionsSeeder::class);
    }
}
