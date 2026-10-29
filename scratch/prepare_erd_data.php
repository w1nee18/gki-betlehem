<?php
$data = json_decode(file_get_contents('scratch/schema_dump.json'), true);

$clean = [];
foreach ($data as $table => $info) {
    if (in_array($table, ['migrations', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens', 'sessions', 'notifications'])) continue;
    
    $cols = [];
    foreach ($info['columns'] as $c) {
        $cols[] = [
            'name' => $c['field'],
            'type' => $c['type'],
            'pk' => $c['key'] === 'PRI',
            'fk' => $c['key'] === 'MUL',
        ];
    }
    
    $clean[$table] = [
        'columns' => $cols,
        'fks' => $info['foreign_keys']
    ];
}

file_put_contents('scratch/clean_erd_data.json', json_encode($clean, JSON_PRETTY_PRINT));
echo "Clean data saved. Count: " . count($clean) . "\n";
