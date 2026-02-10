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

$tables = ['users', 'products', 'password_reset_tokens', 'failed_jobs', 'personal_access_tokens'];

foreach ($tables as $tableName) {
    if (!Schema::connection('sqlite_dump')->hasTable($tableName)) {
        echo "Table $tableName does not exist in SQLite. Skipping.\n";
        continue;
    }

    echo "Migrating table: $tableName...\n";
    $rows = DB::connection('sqlite_dump')->table($tableName)->get();
    
    if ($rows->isEmpty()) {
        echo "Table $tableName is empty.\n";
        continue;
    }

    // Clean MySQL table before inserting if needed, or just insert
    // Since we just ran migrations, they should be empty.
    DB::table($tableName)->truncate();

    foreach ($rows as $row) {
        $data = (array)$row;
        DB::table($tableName)->insert($data);
    }
    
    echo "Migrated " . $rows->count() . " rows into $tableName.\n";
}

echo "Data migration complete.\n";
