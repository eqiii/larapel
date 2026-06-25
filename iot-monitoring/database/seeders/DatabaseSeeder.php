<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Device;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Test User
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        // Seed Devices
        Device::firstOrCreate(
            ['topic_prefix' => 'eqiww/sensor'],
            [
                'name' => 'DHT22 Sensor (Temp & Humid)',
                'type' => 'sensor',
                'status' => 'online',
                'last_seen_at' => now(),
            ]
        );

        Device::firstOrCreate(
            ['topic_prefix' => 'eqiww/servo'],
            [
                'name' => 'Servo SG90 Motor',
                'type' => 'actuator',
                'status' => 'online',
                'last_seen_at' => now(),
            ]
        );

        Device::firstOrCreate(
            ['topic_prefix' => 'eqiww/lcd'],
            [
                'name' => '16x2 LCD Display',
                'type' => 'display',
                'status' => 'online',
                'last_seen_at' => now(),
            ]
        );
    }
}
