<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Models\Member;
use App\Services\HikvisionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TestFaceUpload extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hikvision:test-face-upload {member_id : Member ID to test face upload} {--device-id= : Specific device ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test face image upload to Hikvision device';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $memberId = $this->argument('member_id');
        $deviceId = $this->option('device-id');

        // Get member
        $member = Member::with('user')->find($memberId);
        if (!$member) {
            $this->error("Member with ID {$memberId} not found!");
            return Command::FAILURE;
        }

        // Check if member has image
        if (!$member->user || !$member->user->image) {
            $this->error("Member does not have a profile image!");
            return Command::FAILURE;
        }

        $imagePath = public_path($member->user->image);
        if (!file_exists($imagePath)) {
            $this->error("Image file not found at: {$imagePath}");
            return Command::FAILURE;
        }

        // Get device
        if ($deviceId) {
            $device = Device::where('id', $deviceId)->where('status', true)->first();
            if (!$device) {
                $this->error("Active device with ID {$deviceId} not found!");
                return Command::FAILURE;
            }
        } else {
            $device = Device::where('status', true)->first();
            if (!$device) {
                $this->error("No active Hikvision device found!");
                return Command::FAILURE;
            }
        }

        $this->info("Using device: {$device->name} ({$device->ip_address}:{$device->port})");
        $this->info("Member: {$member->user->name} (ID: {$member->id})");
        $this->info("Image: {$member->user->image}");
        $this->info("Image Path: {$imagePath}");
        $this->info("Image Size: " . filesize($imagePath) . " bytes");
        $this->newLine();

        // Extract numeric employeeNo
        $rawEmployeeNo = $member->employee_no ?? $member->member_id ?? $member->id;
        $employeeNo = preg_replace('/[^0-9]/', '', (string)$rawEmployeeNo);
        if (empty($employeeNo)) {
            $employeeNo = (string)$rawEmployeeNo;
        }
        $employeeNo = (string)$employeeNo;

        $this->info("Employee No: {$employeeNo}");
        $this->newLine();

        try {
            $hikvision = new HikvisionService($device);
            
            // First, ensure user exists on device
            $this->info("Ensuring user exists on device...");
            $userName = $member->user->name;
            $createResult = $hikvision->createUser($employeeNo, $userName);
            
            if (!$createResult['success'] && 
                isset($createResult['error']) && 
                (strpos(strtolower($createResult['error']), 'checkuser') !== false ||
                 strpos(strtolower($createResult['error']), 'invalid content') !== false)) {
                $this->warn("⚠ User may already exist. Trying to update...");
                $updateResult = $hikvision->updateUser($employeeNo, $userName);
                if (!$updateResult['success']) {
                    $this->warn("⚠ Update also failed, but continuing with face upload...");
                } else {
                    $this->info("✅ User updated successfully.");
                }
            } elseif ($createResult['success']) {
                $this->info("✅ User created successfully.");
            } else {
                $this->warn("⚠ User creation failed: " . ($createResult['error'] ?? 'Unknown error') . ". Continuing with face upload...");
            }
            
            $this->info("Waiting 2 seconds for device to process...");
            sleep(2); // Wait for device to process
            
            $this->newLine();
            $this->info("Uploading face image...");
            $result = $hikvision->uploadFace($employeeNo, $imagePath);

            if ($result['success']) {
                $this->info("✅ Face upload successful!");
                if (isset($result['data'])) {
                    $this->line("Response: " . json_encode($result['data'], JSON_PRETTY_PRINT));
                }
                return Command::SUCCESS;
            } else {
                $this->error("❌ Face upload failed!");
                $this->line("Error: " . ($result['error'] ?? 'Unknown error'));
                if (isset($result['http_code'])) {
                    $this->line("HTTP Code: " . $result['http_code']);
                }
                if (isset($result['data'])) {
                    $this->line("Response: " . substr($result['data'], 0, 500));
                }
                return Command::FAILURE;
            }
        } catch (\Exception $e) {
            $this->error("❌ Exception: " . $e->getMessage());
            Log::error("Face upload test exception: " . $e->getMessage(), [
                'member_id' => $member->id,
                'device_id' => $device->id,
            ]);
            return Command::FAILURE;
        }
    }
}
