<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;

if (!env('CREATE_DEFAULT_ADMIN', false)) {
    echo "Skipping default admin creation. Set CREATE_DEFAULT_ADMIN=1 in your .env to enable.\n";
    exit(0);
}

$user = User::firstOrCreate([
    'email' => 'admin@example.com',
], [
    'name' => 'Admin User',
    'usage_mode' => 'individual',
    'role' => 'admin',
    'status' => 'active',
    'password' => 'Xp3nd@Budget2026!',
]);
echo "Admin user ID: {$user->id} email: {$user->email}\n";
