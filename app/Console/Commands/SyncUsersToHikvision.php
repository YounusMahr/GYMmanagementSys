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
        // Get device
        $deviceId = $this->option('device-id');
        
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
        $this->newLine();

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

        $hikvision = new HikvisionService($device);
        $successCount = 0;
        $failCount = 0;
        $skippedCount = 0;

        $bar = $this->output->createProgressBar($members->count());
        $bar->start();

        foreach ($members as $member) {
            try {
                // Use employee_no if available, otherwise use member_id
                // Remove non-numeric characters if employee_no contains letters (e.g., "M-2" -> "2")
                $rawEmployeeNo = $member->employee_no ?? $member->member_id ?? $member->id;
                // Try to extract numeric part, or use as-is if already numeric
                $employeeNo = preg_replace('/[^0-9]/', '', (string)$rawEmployeeNo);
                // If empty after removing non-numeric, use the original value
                if (empty($employeeNo)) {
                    $employeeNo = (string)$rawEmployeeNo;
                }
                $userName = $member->user->name;

                // Try to create user (POST)
                $result = $hikvision->createUser($employeeNo, $userName);
                
                // If creation fails with "checkUser" error, user might already exist - try update instead
                if (!$result['success'] && 
                    isset($result['error']) && 
                    strpos($result['error'], 'checkUser') !== false) {
                    // User might already exist, try updating instead
                    $this->line("  ℹ User might already exist, trying to update...");
                    $result = $hikvision->updateUser($employeeNo, $userName);
                }
                
                if ($result['success']) {
                    $successCount++;
                    
                    // Ensure validity period is properly set via PUT request (fixes "Time Duration Failed")
                    $modifyResult = $hikvision->modifyUserInfo($employeeNo, $userName);
                    if ($modifyResult['success']) {
                        $this->newLine();
                        $this->line("  ✓ Validity period set for {$userName}");
                    } else {
                        $this->newLine();
                        $this->warn("  ⚠ Failed to set validity period for {$userName}: " . ($modifyResult['error'] ?? 'Unknown error'));
                    }
                    
                    // Set user permission/access group (fixes "Permission Denied")
                    $permissionResult = $hikvision->setUserPermission($employeeNo);
                    if ($permissionResult['success']) {
                        $this->newLine();
                        $this->line("  ✓ Permission set for {$userName}");
                    } else {
                        $this->newLine();
                        $this->warn("  ⚠ Failed to set permission for {$userName}: " . ($permissionResult['error'] ?? 'Unknown error'));
                    }
                    
                    // Upload face image if available
                    if ($member->user->image && file_exists(public_path($member->user->image))) {
                        $faceResult = $hikvision->uploadFace($employeeNo, public_path($member->user->image));
                        if ($faceResult['success']) {
                            $this->newLine();
                            $this->line("  ✓ Face image uploaded for {$userName}");
                        } else {
                            $this->newLine();
                            $this->warn("  ⚠ Face image upload failed for {$userName}: " . ($faceResult['error'] ?? 'Unknown error'));
                        }
                    }
                } else {
                    $failCount++;
                    $this->newLine();
                    $this->error("  ✗ Failed to sync {$userName}: " . ($result['error'] ?? 'Unknown error'));
                }
            } catch (\Exception $e) {
                $failCount++;
                $this->newLine();
                $this->error("  ✗ Exception for {$member->user->name}: " . $e->getMessage());
                Log::error("Sync user error: " . $e->getMessage(), [
                    'member_id' => $member->id,
                    'employee_no' => $employeeNo ?? null,
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Summary
        $this->info("Sync Summary:");
        $this->line("  ✅ Success: {$successCount}");
        $this->line("  ❌ Failed: {$failCount}");
        $this->line("  ⏭ Skipped: {$skippedCount}");
        $this->line("  📊 Total: {$members->count()}");

        return Command::SUCCESS;
    }
}
