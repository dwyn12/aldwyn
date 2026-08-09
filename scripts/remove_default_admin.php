<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\User;

$email = 'admin@example.com';
$user = User::where('email', $email)->first();
if (! $user) {
    echo "No user found with email: {$email}\n";
    exit(0);
}

$user->delete();
echo "Deleted user: {$email}\n";
