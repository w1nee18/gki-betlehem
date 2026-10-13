<?php
/**
 * Script untuk menandai semua migration "Pending" sebagai sudah dijalankan
 * dengan cara memasukkan langsung ke tabel migrations (fake migrate)
 */

$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=gkibetlehem', 'root', '');

// Ambil batch terbesar yang sudah ada
$stmt = $pdo->query('SELECT MAX(`batch`) as max_batch FROM `migrations`');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$nextBatch = ($row['max_batch'] ?? 0) + 1;

// Daftar migration yang pending
$pendingMigrations = [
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

$stmt = $pdo->prepare('INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES (?, ?)');

foreach ($pendingMigrations as $migration) {
    $stmt->execute([$migration, $nextBatch]);
    echo "Marked: $migration (batch $nextBatch)\n";
}

echo "\nSelesai! Semua migration pending sudah ditandai sebagai selesai.\n";
