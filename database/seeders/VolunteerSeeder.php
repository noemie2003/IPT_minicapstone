<?php

namespace Database\Seeders;

use App\Models\Volunteer;
use App\Models\User;
use App\Models\ServiceOpportunity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VolunteerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $volunteerUser = User::where('email', 'volunteer@volunteer.com')->first();
        $opp1 = ServiceOpportunity::first();

        Volunteer::create([
            'user_id' => $volunteerUser->id,
            'service_opportunity_id' => $opp1->id,
            'status' => 'approved',
            'image' => 'volunteers/vol1.jpg',
            'hours_contributed' => 4.5,
            'notes' => 'Great volunteer!',
        ]);
    }
}

