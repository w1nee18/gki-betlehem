<?php
/**
 * Fix InnoDB tablespace orphan files (error 1813)
 * Hapus file .ibd dari disk untuk tabel yang corrupt
 */

$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=gkibetlehem', 'root', '');

// Dapatkan datadir MySQL
$stmt = $pdo->query("SHOW VARIABLES LIKE 'datadir'");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$datadir = rtrim($row['Value'], '/\\');
echo "MySQL datadir: $datadir\n";

$dbDir = $datadir . DIRECTORY_SEPARATOR . 'gkibetlehem';
echo "Database directory: $dbDir\n\n";

// Tabel yang corrupt - perlu dihapus file .ibd-nya
$corruptTables = [
    'sektor', 'jemaat', 'kategori_keuangan', 'keuangan',
    'kategori_inventaris', 'inventaris', 'pengajuan_sakramen',
    'detail_pernikahan', 'detail_pemakaman', 'detail_baptis',
    'detail_sidi', 'events', 'pendaftaran_event', 'permohonan_doa',
];

echo "=== Checking and deleting orphan .ibd files ===\n";
foreach ($corruptTables as $table) {
    $ibdFile = $dbDir . DIRECTORY_SEPARATOR . $table . '.ibd';
    if (file_exists($ibdFile)) {
        if (unlink($ibdFile)) {
            echo "  Deleted: $ibdFile\n";
        } else {
            echo "  FAILED to delete: $ibdFile\n";
        }
    } else {
        echo "  Not found (already clean): $ibdFile\n";
    }
    
    // Also check for .frm files (MySQL 5.x)
    $frmFile = $dbDir . DIRECTORY_SEPARATOR . $table . '.frm';
    if (file_exists($frmFile)) {
        if (unlink($frmFile)) {
            echo "  Deleted: $frmFile\n";
        } else {
            echo "  FAILED to delete: $frmFile\n";
        }
    }
}

echo "\nSelesai! Silakan jalankan: php artisan migrate\n";
