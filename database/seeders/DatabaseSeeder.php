<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Package;
use App\Models\Trainer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data User (Admin & Member)
        User::create([
            'name' => 'Admin MuscleLab',
            'email' => 'admin@gym.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Yoga Finanda',
            'email' => 'yoga@gym.com',
            'password' => Hash::make('password123'),
            'role' => 'member',
        ]);

        // 2. Buat Data Paket Gym
        Package::create([
            'name' => 'GO BASIC PLAN',
            'price' => 150000,
            'duration_days' => 30,
        ]);

        Package::create([
            'name' => 'PREMIUM PLAN',
            'price' => 300000,
            'duration_days' => 90,
        ]);

        // 3. Buat Data Trainer
        Trainer::create([
            'name' => 'Budi Santoso',
            'specialty' => 'Weightlifting & Bulking',
        ]);

        Trainer::create([
            'name' => 'Siti Rahma',
            'specialty' => 'Cardio & Fat Loss',
        ]);
    }
}