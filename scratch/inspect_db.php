<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = DB::select('SHOW TABLES');
$dbName = DB::getDatabaseName();
$prop = 'Tables_in_' . $dbName;

$schemaInfo = [];

foreach ($tables as $t) {
    $tableName = $t->$prop;
    if (in_array($tableName, ['migrations', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'])) continue;
    
    $columns = DB::select("SHOW COLUMNS FROM `$tableName`");
    $foreignKeys = DB::select("
        SELECT 
            COLUMN_NAME, 
            REFERENCED_TABLE_NAME, 
            REFERENCED_COLUMN_NAME 
        FROM 
            INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
        WHERE 
            TABLE_SCHEMA = '$dbName' 
            AND TABLE_NAME = '$tableName' 
            AND REFERENCED_TABLE_NAME IS NOT NULL
    ");
    
    $cols = [];
    foreach ($columns as $c) {
        $cols[] = [
            'field' => $c->Field,
            'type' => $c->Type,
            'key' => $c->Key,
            'null' => $c->Null,
        ];
    }
    
    $fks = [];
    foreach ($foreignKeys as $fk) {
        $fks[] = [
            'column' => $fk->COLUMN_NAME,
            'ref_table' => $fk->REFERENCED_TABLE_NAME,
            'ref_column' => $fk->REFERENCED_COLUMN_NAME
        ];
    }
    
    $schemaInfo[$tableName] = [
        'columns' => $cols,
        'foreign_keys' => $fks
    ];
}

file_put_contents('scratch/schema_dump.json', json_encode($schemaInfo, JSON_PRETTY_PRINT));
echo "Schema dumped successfully. Tables count: " . count($schemaInfo) . "\n";
