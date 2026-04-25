<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Models\Member;
use App\Services\HikvisionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncUsersToHikvision extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hikvision:sync-users {--device-id= : Specific device ID to sync to} {--member-id= : Sync specific member only} {--force : Force sync even if user exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync all members/users to Hikvision device';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get active devices
        $deviceId = $this->option('device-id');
        
        if ($deviceId) {
            $devices = Device::where('id', $deviceId)->where('status', true)->get();
            if ($devices->isEmpty()) {
                $this->error("Active device with ID {$deviceId} not found!");
                return Command::FAILURE;
            }
        } else {
            $devices = Device::where('status', true)->get();
            if ($devices->isEmpty()) {
                $this->error("No active Hikvision devices found!");
                return Command::FAILURE;
            }
        }

        $this->info("Found {$devices->count()} active device(s) to sync.");

        // Get members to sync
        $memberId = $this->option('member-id');
        
        if ($memberId) {
            $members = Member::where('id', $memberId)->with('user')->get();
            if ($members->isEmpty()) {
                $this->error("Member with ID {$memberId} not found!");
                return Command::FAILURE;
            }
        } else {
            $members = Member::where('status', 1)->with('user')->get();
            if ($members->isEmpty()) {
                $this->warn("No active members found to sync.");
                return Command::SUCCESS;
            }
        }

        $this->info("Found {$members->count()} member(s) to sync");
        $this->newLine();

        foreach ($devices as $device) {
            $this->info(">>> Syncing to device: {$device->name} ({$device->ip_address}:{$device->port})");
            
            $hikvision = new HikvisionService($device);
            $successCount = 0;
            $failCount = 0;
            $skippedCount = 0;

            $bar = $this->output->createProgressBar($members->count());
            $bar->start();

            foreach ($members as $member) {
                try {
                    // Use employee_no if available, otherwise use member_id
                    $rawEmployeeNo = $member->employee_no ?? $member->member_id ?? $member->id;
                    $employeeNo = preg_replace('/[^0-9]/', '', (string)$rawEmployeeNo);
                    if (empty($employeeNo)) {
                        $employeeNo = (string)$rawEmployeeNo;
                    }
                    $userName = $member->user->name;

                    // Try to create user (POST)
                    $result = $hikvision->createUser($employeeNo, $userName);
                    
                    if (!$result['success'] && 
                        isset($result['error']) && 
                        (strpos($result['error'], 'checkUser') !== false || strpos($result['error'], 'employeeNoAlreadyExist') !== false)) {
                        $result = $hikvision->updateUser($employeeNo, $userName);
                    }
                    
                    if ($result['success']) {
                        $successCount++;
                        
                        // Set validity period
                        $hikvision->modifyUserInfo($employeeNo, $userName);
                        
                        // Set user permission
                        $hikvision->setUserPermission($employeeNo);
                        
                        // Upload face image if available
                        if ($member->user->image && file_exists(public_path($member->user->image))) {
                            $hikvision->uploadFace($employeeNo, public_path($member->user->image));
                        }
                    } else {
                        $failCount++;
                    }
                } catch (\Exception $e) {
                    $failCount++;
                    Log::error("Sync user error for device {$device->name}: " . $e->getMessage(), [
                        'member_id' => $member->id,
                        'device_id' => $device->id,
                    ]);
                }

                $bar->advance();
            }

            $bar->finish();
            $this->newLine(2);

            $this->line("  Device {$device->name} Summary:");
            $this->line("    ✅ Success: {$successCount}");
            $this->line("    ❌ Failed: {$failCount}");
            $this->newLine();
        }

        $this->info("Overall sync process completed.");

        return Command::SUCCESS;
    }
}
