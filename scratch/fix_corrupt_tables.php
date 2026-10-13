<?php
/**
 * Fix corrupt InnoDB tables (error 1932 - table doesn't exist in engine)
 * Cara: hapus definisi tabel dari MySQL, lalu migrate ulang
 */

$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=gkibetlehem', 'root', '');
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

// Tabel yang corrupt (1932 error) - urutkan dari yang punya foreign key dulu
$corruptTables = [
    // Child tables first (hapus lebih dulu)
    'detail_baptis',
    'detail_sidi',
    'detail_pernikahan',
    'detail_pemakaman',
    'pendaftaran_event',
    'pengajuan_sakramen',
    'permohonan_doa',
    'inventaris',
    'keuangan',
    'events',
    // Parent tables
    'kategori_inventaris',
    'kategori_keuangan',
    'sektor',
    'jemaat',
];

echo "=== Dropping corrupt tables ===\n";
foreach ($corruptTables as $table) {
    try {
        $pdo->exec("DROP TABLE IF EXISTS `$table`");
        echo "  Dropped: $table\n";
    } catch (PDOException $e) {
        echo "  ERROR dropping $table: " . $e->getMessage() . "\n";
    }
}

// Juga hapus dari tabel migrations agar bisa di-migrate ulang
$migrations_to_remove = [
    '2026_08_07_000001_create_sektor_table',
    '2026_08_07_000002_create_jemaat_table',
    '2026_08_07_000003_add_id_jemaat_to_phmj_table',
    '2026_08_07_000004_replace_sektor_string_with_id_sektor_in_kebaktian_table',
    '2026_08_31_152131_add_performance_optimization_indexes',
    '2026_09_10_000001_add_id_phmj_to_sektor_table',
    '2026_09_16_000001_add_id_user_to_jemaat_table',
    '2026_09_16_000002_modify_status_keanggotaan_in_jemaat_table',
    '2026_09_16_000003_create_kategori_keuangan_table',
    '2026_09_16_000004_create_keuangan_table',
    '2026_09_16_000005_create_kategori_inventaris_table',
    '2026_09_16_000006_create_inventaris_table',
    '2026_09_16_000007_create_pengajuan_sakramen_table',
    '2026_09_16_000008_create_detail_pernikahan_table',
    '2026_09_16_000009_create_detail_pemakaman_table',
    '2026_09_16_000010_create_events_table',
    '2026_09_16_000011_create_pendaftaran_event_table',
    '2026_09_16_000012_create_permohonan_doa_table',
    '2026_10_01_000001_add_berkas_digital_sakramen',
];

echo "\n=== Removing from migrations table ===\n";
$stmt = $pdo->prepare("DELETE FROM `migrations` WHERE `migration` = ?");
foreach ($migrations_to_remove as $mig) {
    $stmt->execute([$mig]);
    echo "  Removed migration record: $mig\n";
}

$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
echo "\nSelesai! Silakan jalankan: php artisan migrate\n";
