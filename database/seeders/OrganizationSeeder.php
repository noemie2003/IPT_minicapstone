<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Organization::create([
            'name' => 'Red Cross',
            'description' => 'Humanitarian organization.',
            'contact_email' => 'contact@redcross.org',
            'contact_phone' => '123-456-7890',
            'logo' => 'logos/redcross.png',
        ]);

        Organization::create([
            'name' => 'Greenpeace',
            'description' => 'Environmental protection.',
            'contact_email' => 'info@greenpeace.org',
            'contact_phone' => '098-765-4321',
        ]);
    }
}

