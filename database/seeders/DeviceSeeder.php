<?php

namespace Database\Seeders;

use App\Models\Device;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if device already exists
        if (Device::where('ip_address', '192.168.100.97')->exists()) {
            $this->command->info('Device already exists. Skipping...');
            return;
        }

        Device::create([
            'name' => 'Main Entrance Device',
            'ip_address' => '192.168.100.97',
            'username' => 'admin',
            'password' => 'genwizz.com',
            'port' => 80,
            'status' => true,
        ]);

        $this->command->info('Default Hikvision device created successfully!');
    }
}
