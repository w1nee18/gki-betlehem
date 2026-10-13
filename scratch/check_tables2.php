<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=gkibetlehem', 'root', '');

// Show all tables
$stmt = $pdo->query('SHOW TABLES');
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "=== Tables visible in SHOW TABLES ===\n";
foreach ($tables as $table) {
    echo "  - $table\n";
}

echo "\n=== Testing each table ===\n";
foreach ($tables as $table) {
    try {
        $pdo->query("SELECT COUNT(*) FROM `$table`");
        echo "  OK: $table\n";
    } catch (PDOException $e) {
        echo "  ERROR: $table => " . $e->getMessage() . "\n";
    }
}
