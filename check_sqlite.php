<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Define SQLite connection dynamically
config(['database.connections.sqlite_dump' => [
    'driver' => 'sqlite',
    'database' => database_path('database.sqlite'),
    'prefix' => '',
]]);

$tables = DB::connection('sqlite_dump')->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%';");

foreach ($tables as $table) {
    $tableName = $table->name;
    try {
        $count = DB::connection('sqlite_dump')->table($tableName)->count();
        echo "Table: $tableName - Count: $count\n";
    } catch (\Exception $e) {
        echo "Table: $tableName - Could not count (maybe no columns or other issue)\n";
    }
}
