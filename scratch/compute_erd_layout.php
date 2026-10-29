<?php
// Script to generate high-resolution SVG and HTML ERD for GKI Betlehem Dok II Jayapura

$cleanData = json_decode(file_get_contents('scratch/clean_erd_data.json'), true);

// Table definitions with UI layout positions, module categories, and display attributes
$tablesLayout = [
    // --- MODULE: ROLE & USER (Left/Top-Left) ---
    'role' => [
        'title' => 'role',
        'category' => 'User & Akses',
        'color' => '#3b82f6', // Blue
        'bg_header' => '#1d4ed8',
        'x' => 580,
        'y' => 180,
        'w' => 280,
    ],
    'users' => [
        'title' => 'users',
        'category' => 'User & Akses',
        'color' => '#3b82f6',
        'bg_header' => '#1d4ed8',
        'x' => 580,
        'y' => 400,
        'w' => 310,
    ],
    'konten' => [
        'title' => 'konten',
        'category' => 'Publikasi',
        'color' => '#64748b', // Slate
        'bg_header' => '#475569',
        'x' => 180,
        'y' => 400,
        'w' => 280,
    ],

    // --- MODULE: KELEMBAGAAN & WILAYAH (Top-Center) ---
    'sektor' => [
        'title' => 'sektor',
        'category' => 'Wilayah & Pelayanan',
        'color' => '#06b6d4', // Cyan
        'bg_header' => '#0e7490',
        'x' => 1100,
        'y' => 180,
        'w' => 300,
    ],
    'phmj_jabatan' => [
        'title' => 'phmj_jabatan',
        'category' => 'Kepengurusan Majelis',
        'color' => '#8b5cf6', // Violet
        'bg_header' => '#6d28d9',
        'x' => 1600,
        'y' => 160,
        'w' => 280,
    ],
    'phmj' => [
        'title' => 'phmj',
        'category' => 'Kepengurusan Majelis',
        'color' => '#8b5cf6',
        'bg_header' => '#6d28d9',
        'x' => 1600,
        'y' => 380,
        'w' => 310,
    ],

    // --- MODULE: JEMAAT (Central Core Entity) ---
    'jemaat' => [
        'title' => 'jemaat',
        'category' => 'Master Data Jemaat (Core)',
        'color' => '#14b8a6', // Teal
        'bg_header' => '#0f766e',
        'x' => 1080,
        'y' => 520,
        'w' => 350,
    ],

    // --- MODULE: IBADAH & LITURGI (Right & Far-Right) ---
    'kategorial' => [
        'title' => 'kategorial',
        'category' => 'Ibadah & Liturgi',
        'color' => '#0284c7', // Sky Blue
        'bg_header' => '#0369a1',
        'x' => 2120,
        'y' => 180,
        'w' => 280,
    ],
    'kebaktian' => [
        'title' => 'kebaktian',
        'category' => 'Ibadah & Liturgi',
        'color' => '#0284c7',
        'bg_header' => '#0369a1',
        'x' => 2120,
        'y' => 460,
        'w' => 340,
    ],
    'petugas_kebaktian' => [
        'title' => 'petugas_kebaktian',
        'category' => 'Pelayan Ibadah',
        'color' => '#6366f1', // Indigo
        'bg_header' => '#4338ca',
        'x' => 1600,
        'y' => 740,
        'w' => 310,
    ],
    'kebaktian_detail' => [
        'title' => 'kebaktian_detail',
        'category' => 'Ibadah & Liturgi',
        'color' => '#0284c7',
        'bg_header' => '#0369a1',
        'x' => 2120,
        'y' => 970,
        'w' => 320,
    ],
    'jadwal_kategorial' => [
        'title' => 'jadwal_kategorial',
        'category' => 'Ibadah & Liturgi',
        'color' => '#0284c7',
        'bg_header' => '#0369a1',
        'x' => 2580,
        'y' => 460,
        'w' => 290,
    ],

    // --- MODULE: KEUANGAN & INVENTARIS (Left Side, Middle-Bottom) ---
    'kategori_keuangan' => [
        'title' => 'kategori_keuangan',
        'category' => 'Keuangan',
        'color' => '#eab308', // Amber/Yellow
        'bg_header' => '#b45309',
        'x' => 180,
        'y' => 840,
        'w' => 280,
    ],
    'keuangan' => [
        'title' => 'keuangan',
        'category' => 'Keuangan',
        'color' => '#eab308',
        'bg_header' => '#b45309',
        'x' => 180,
        'y' => 1080,
        'w' => 320,
    ],
    'kategori_inventaris' => [
        'title' => 'kategori_inventaris',
        'category' => 'Inventaris / Aset',
        'color' => '#ec4899', // Pink
        'bg_header' => '#be185d',
        'x' => 180,
        'y' => 1540,
        'w' => 280,
    ],
    'inventaris' => [
        'title' => 'inventaris',
        'category' => 'Inventaris / Aset',
        'color' => '#ec4899',
        'bg_header' => '#be185d',
        'x' => 180,
        'y' => 1760,
        'w' => 320,
    ],

    // --- MODULE: LAYANAN SURAT & DOKUMEN ---
    'surat_keterangan' => [
        'title' => 'surat_keterangan',
        'category' => 'Layanan Surat',
        'color' => '#f43f5e', // Rose
        'bg_header' => '#be123c',
        'x' => 640,
        'y' => 1240,
        'w' => 320,
    ],

    // --- MODULE: SAKRAMEN (Bottom Center) ---
    'pengajuan_sakramen' => [
        'title' => 'pengajuan_sakramen',
        'category' => 'Pelayanan Sakramen',
        'color' => '#10b981', // Emerald
        'bg_header' => '#047857',
        'x' => 1100,
        'y' => 1240,
        'w' => 340,
    ],
    'detail_pernikahan' => [
        'title' => 'detail_pernikahan',
        'category' => 'Pelayanan Sakramen',
        'color' => '#10b981',
        'bg_header' => '#047857',
        'x' => 880,
        'y' => 1760,
        'w' => 300,
    ],
    'detail_pemakaman' => [
        'title' => 'detail_pemakaman',
        'category' => 'Pelayanan Sakramen',
        'color' => '#10b981',
        'bg_header' => '#047857',
        'x' => 1280,
        'y' => 1760,
        'w' => 300,
    ],

    // --- MODULE: KEGIATAN & PENDAFTARAN (Bottom Right-Center) ---
    'kegiatan' => [
        'title' => 'kegiatan',
        'category' => 'Kegiatan Gereja',
        'color' => '#f97316', // Orange
        'bg_header' => '#c2410c',
        'x' => 1650,
        'y' => 1240,
        'w' => 320,
    ],
    'pendaftaran_kegiatan' => [
        'title' => 'pendaftaran_kegiatan',
        'category' => 'Kegiatan Gereja',
        'color' => '#f97316',
        'bg_header' => '#c2410c',
        'x' => 1650,
        'y' => 1660,
        'w' => 320,
    ],
];

// Calculate height for each table based on columns
$lineHeight = 22;
$headerHeight = 44;
$padding = 16;

foreach ($tablesLayout as $tKey => &$tInfo) {
    $cols = $cleanData[$tKey]['columns'] ?? [];
    $tInfo['h'] = $headerHeight + (count($cols) * $lineHeight) + $padding;
}
unset($tInfo);

// Compute relationships
$relationships = [];
foreach ($cleanData as $tbl => $info) {
    if (!isset($tablesLayout[$tbl])) continue;
    foreach ($info['fks'] as $fk) {
        $refTable = $fk['ref_table'];
        if (!isset($tablesLayout[$refTable])) continue;
        $relationships[] = [
            'from_table' => $tbl,
            'from_col' => $fk['column'],
            'to_table' => $refTable,
            'to_col' => $fk['ref_column'],
        ];
    }
}

file_put_contents('scratch/erd_computed_layout.json', json_encode([
    'tables' => $tablesLayout,
    'relationships' => $relationships,
    'clean_data' => $cleanData
], JSON_PRETTY_PRINT));

echo "ERD Layout computed successfully! Total Tables: " . count($tablesLayout) . ", Total Relationships: " . count($relationships) . "\n";
