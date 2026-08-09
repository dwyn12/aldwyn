<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';

// Boot the application
$app->boot();

try {
    $db = $app['db']->connection()->getPdo();
    echo "✓ Database connection successful\n";
    $config = $app['config']->get('database.connections.sqlite.database');
    echo 'Database file: '.$config."\n";
} catch (Throwable $e) {
    echo '✗ Database error: '.$e->getMessage()."\n";
    echo $e->getFile().':'.$e->getLine()."\n";
}

echo "✓ App bootstrap successful\n";
