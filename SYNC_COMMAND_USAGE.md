# Hikvision Sync Command Usage

## Command: `hikvision:sync-users`

This command syncs members/users from your database to the Hikvision device.

### Basic Usage

```bash
# Sync all active members to the active device
php artisan hikvision:sync-users

# Sync specific member by ID
php artisan hikvision:sync-users --member-id=1

# Sync to specific device by device ID
php artisan hikvision:sync-users --device-id=1

# Force sync (update even if user exists)
php artisan hikvision:sync-users --force

# Combine options
php artisan hikvision:sync-users --device-id=1 --member-id=2 --force
```

### Options

- `--device-id=ID` : Sync to a specific device (by device ID)
- `--member-id=ID` : Sync only a specific member (by member ID)
- `--force` : Force sync even if user already exists on device

### Examples

```bash
# Sync all active members
php artisan hikvision:sync-users

# Sync member ID 5 to device ID 1
php artisan hikvision:sync-users --device-id=1 --member-id=5

# Force sync all members (will update existing users)
php artisan hikvision:sync-users --force
```

### What the Command Does

1. **Finds the active device** (or uses specified device-id)
2. **Gets members to sync** (all active members or specific member-id)
3. **For each member:**
   - Extracts numeric employeeNo from member_id/employee_no
   - Creates/updates user on device with name and employeeNo
   - Sets validity period (10 years from now)
   - Uploads face image if member has profile image
4. **Shows summary** with success/failed counts

### Output Example

```
Using device: Main Entrance Device (192.168.100.97:80)

Found 2 member(s) to sync

 0/2 [>---------------------------]   0%
  ✓ Face image uploaded for John Doe

 1/2 [==============>-------------]  50%
  ✓ Face image uploaded for Jane Smith

 2/2 [============================] 100%

Sync Summary:
  ✅ Success: 2
  ❌ Failed: 0
  ⏭ Skipped: 0
  📊 Total: 2
```

### Schedule Automatic Sync (Optional)

You can schedule this command to run automatically. Add to `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule): void
{
    // Sync members daily at 2 AM
    $schedule->command('hikvision:sync-users')->dailyAt('02:00');
    
    // Or sync every hour
    // $schedule->command('hikvision:sync-users')->hourly();
}
```

### Notes

- Only active members (`status = 1`) are synced
- Only active devices are used
- EmployeeNo is automatically converted to numeric format (e.g., "M-2" → "2")
- Face images are uploaded if available in member profile
- The command handles existing users by attempting to update them

