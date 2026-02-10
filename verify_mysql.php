onten<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    $count = DB::table('products')->count();
    echo "Products count in MySQL: $count\n";
    
    $usersCount = DB::table('users')->count();
    echo "Users count in MySQL: $usersCount\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
