<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Device;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First, deactivate all existing devices to ensure only the seeder's configuration is active
        Device::query()->update(['status' => false]);

        // Update or create the live device
        Device::updateOrCreate(
            ['name' => 'Live Entrance Device'],
            [
                // Use public IP (NO http/https prefix)
                'ip_address' => '187.124.115.191',
                'username'   => 'admin',
                'password'   => 'genwizz.com',
                'port'       => 9000, // Custom port from your tunnel
                'status'     => true,
            ]
        );

        $this->command->info('Hikvision live device updated successfully! Other devices have been deactivated.');
    }
}