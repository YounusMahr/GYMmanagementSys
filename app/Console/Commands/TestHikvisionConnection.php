<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Services\HikvisionService;
use Illuminate\Console\Command;

class TestHikvisionConnection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hikvision:test {device_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Hikvision device connection';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $deviceId = $this->argument('device_id');
        
        if ($deviceId) {
            $device = Device::find($deviceId);
            if (!$device) {
                $this->error("Device with ID {$deviceId} not found!");
                return Command::FAILURE;
            }
            $devices = collect([$device]);
        } else {
            $devices = Device::all();
            if ($devices->isEmpty()) {
                $this->error("No devices found. Please create a device first.");
                return Command::FAILURE;
            }
        }

        foreach ($devices as $device) {
            $this->info("Testing device: {$device->name} ({$device->ip_address}:{$device->port})");
            $this->line("Username: {$device->username}");
            $this->line("Status: " . ($device->status ? 'Active' : 'Inactive'));
            $this->newLine();

            try {
                $hikvision = new HikvisionService($device);
                
                $this->info("Testing connection...");
                $result = $hikvision->testConnection();

                if ($result['success']) {
                    $this->info("✅ Connection successful!");
                    if (isset($result['data'])) {
                        $this->line("Response: " . substr($result['data'], 0, 200));
                    }
                } else {
                    $this->error("❌ Connection failed!");
                    $this->error("Message: " . $result['message']);
                    
                    if (isset($result['error'])) {
                        $this->error("Error: " . $result['error']);
                    }
                    
                    if (isset($result['http_code'])) {
                        $this->error("HTTP Code: " . $result['http_code']);
                    }
                    
                    if (isset($result['url'])) {
                        $this->line("URL: " . $result['url']);
                    }
                }
            } catch (\Exception $e) {
                $this->error("Exception: " . $e->getMessage());
                $this->error("File: " . $e->getFile() . ":" . $e->getLine());
                $this->error("Trace: " . $e->getTraceAsString());
            }

            $this->newLine();
        }

        return Command::SUCCESS;
    }
}
