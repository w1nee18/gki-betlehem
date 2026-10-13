<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=gkibetlehem', 'root', '');

// Check columns in jemaat table
$stmt = $pdo->query("SHOW COLUMNS FROM `jemaat`");
$jemaatCols = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "=== jemaat columns ===\n";
echo implode(', ', $jemaatCols) . "\n\n";

// Check columns in pengajuan_sakramen table
$stmt = $pdo->query("SHOW COLUMNS FROM `pengajuan_sakramen`");
$sakramenCols = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "=== pengajuan_sakramen columns ===\n";
echo implode(', ', $sakramenCols) . "\n\n";

// Check if berkas_baptis exists
echo "berkas_baptis exists in jemaat: " . (in_array('berkas_baptis', $jemaatCols) ? 'YES' : 'NO') . "\n";
echo "berkas_sidi exists in jemaat: " . (in_array('berkas_sidi', $jemaatCols) ? 'YES' : 'NO') . "\n";
echo "nomor_sertifikat exists in pengajuan_sakramen: " . (in_array('nomor_sertifikat', $sakramenCols) ? 'YES' : 'NO') . "\n";
echo "berkas_resmi exists in pengajuan_sakramen: " . (in_array('berkas_resmi', $sakramenCols) ? 'YES' : 'NO') . "\n";
