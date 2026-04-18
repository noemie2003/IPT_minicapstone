<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@volunteer.com',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'Volunteer User',
            'email' => 'volunteer@volunteer.com',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'Observer User',
            'email' => 'observer@volunteer.com',
            'password' => bcrypt('password'),
        ]);
    }
}

