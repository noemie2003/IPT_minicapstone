<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // RoleSeeder::class, // Skip until Spatie installed
            OrganizationSeeder::class,
            ServiceOpportunitySeeder::class,
            UserSeeder::class,
            VolunteerSeeder::class,
        ]);
    }
}

