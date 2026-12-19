<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Hash;

// Set dummy password for all admins
$admins = App\Models\Admin::all();
foreach ($admins as $admin) {
    $admin->password = Hash::make('1234');
    $admin->save();
    echo "Admin {$admin->email} password set to '1234'\n";
}

// Set dummy password for all users
$users = App\Models\User::all();
foreach ($users as $user) {
    $user->password = Hash::make('1234');
    $user->save();
    echo "User {$user->email} password set to '1234'\n";
}
?>
