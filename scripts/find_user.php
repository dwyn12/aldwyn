<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\User;

$query = $argv[1] ?? null;
$promote = in_array('--promote', $argv, true);
if (! $query) {
    echo "Usage: php scripts/find_user.php <fragment> [--promote]\n";
    exit(1);
}

$matches = User::where('email', 'like', "%{$query}%")
    ->orWhere('name', 'like', "%{$query}%")
    ->get();

if ($matches->isEmpty()) {
    echo "No users found matching: {$query}\n";
    exit(0);
}

foreach ($matches as $u) {
    echo "{$u->id}\t{$u->name}\t{$u->email}\trole:{$u->role}\n";
}

if ($promote && $matches->count() === 1) {
    $u = $matches->first();
    $u->role = 'admin';
    $u->status = 'active';
    $u->save();
    echo "Promoted {$u->email} to admin.\n";
}
