<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$jemaatList = \App\Models\Jemaat::with('sektor')->paginate(10);

$html = view('admin.rekomendasi.index', [
    'tab' => 'sidi',
    'search' => '',
    'statistik' => [
        'total_rekomendasi_baptis' => 15,
        'total_rekomendasi_sidi' => 13,
    ],
    'rekomendasiBaptis' => $jemaatList,
    'rekomendasiSidi' => $jemaatList,
])->render();

echo "Render OK! Length: " . strlen($html) . " bytes\n";
