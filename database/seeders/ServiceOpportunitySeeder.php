<?php

namespace Database\Seeders;

use App\Models\ServiceOpportunity;
use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceOpportunitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $org1 = Organization::first();
        $org2 = Organization::find(2);

        ServiceOpportunity::create([
            'title' => 'Food Distribution',
            'description' => 'Help distribute food to needy families.',
            'start_date' => now()->addDays(7),
            'available_slots' => 10,
            'organization_id' => $org1->id,
        ]);

        ServiceOpportunity::create([
            'title' => 'Tree Planting',
            'description' => 'Plant trees in local park.',
            'start_date' => now()->addDays(14),
            'available_slots' => 20,
            'organization_id' => $org2->id,
        ]);
    }
}

