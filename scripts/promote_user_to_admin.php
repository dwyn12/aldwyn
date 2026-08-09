<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\User;

$email = $argv[1] ?? null;
if (! $email) {
    echo "Usage: php scripts/promote_user_to_admin.php user@example.com\n";
    exit(1);
}

$user = User::where('email', $email)->first();
if (! $user) {
    echo "No user found with email: {$email}\n";
    exit(1);
}

$user->role = 'admin';
$user->status = 'active';
$user->save();

echo "Promoted {$email} to admin and activated account.\n";
