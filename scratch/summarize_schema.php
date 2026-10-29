<?php
$data = json_decode(file_get_contents('scratch/schema_dump.json'), true);

$summary = [];
foreach ($data as $table => $info) {
    $cols = array_map(function($c) {
        $pk = $c['key'] === 'PRI' ? ' [PK]' : '';
        return $c['field'] . ' (' . $c['type'] . ')' . $pk;
    }, $info['columns']);
    
    $fks = array_map(function($fk) {
        return $fk['column'] . ' -> ' . $fk['ref_table'] . '(' . $fk['ref_column'] . ')';
    }, $info['foreign_keys']);
    
    $summary[$table] = [
        'columns' => $cols,
        'foreign_keys' => $fks
    ];
}

file_put_contents('scratch/relational_summary.json', json_encode($summary, JSON_PRETTY_PRINT));

echo "Tables list:\n";
foreach (array_keys($data) as $table) {
    echo "- $table\n";
    if (!empty($data[$table]['foreign_keys'])) {
        foreach ($data[$table]['foreign_keys'] as $fk) {
            echo "    FK: {$fk['column']} -> {$fk['ref_table']}({$fk['ref_column']})\n";
        }
    }
}
