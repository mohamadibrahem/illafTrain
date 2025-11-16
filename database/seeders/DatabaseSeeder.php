<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()
            ->admin()
            ->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('Admin123!'),
            ]);

        $staff = User::factory()
            ->staff()
            ->create([
                'name' => 'Staff User',
                'email' => 'staff@example.com',
                'password' => Hash::make('Staff123!'),
            ]);

        Booking::factory()
            ->count(3)
            ->for($admin, 'creator')
            ->create();

        Booking::factory()
            ->count(2)
            ->for($staff, 'creator')
            ->create();
    }
}
