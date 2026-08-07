<?php

namespace Database\Seeders;

use App\Models\Sektor;
use Illuminate\Database\Seeder;

class SektorSeeder extends Seeder
{
    public function run(): void
    {
        $sektor = [
            ['nama_wilayah' => 'Betania',  'kategori_wilayah' => null, 'deskripsi' => null],
            ['nama_wilayah' => 'Galilea',  'kategori_wilayah' => null, 'deskripsi' => null],
            ['nama_wilayah' => 'Moria',    'kategori_wilayah' => null, 'deskripsi' => null],
            ['nama_wilayah' => 'Kalvari',  'kategori_wilayah' => null, 'deskripsi' => null],
            ['nama_wilayah' => 'Sikhem',   'kategori_wilayah' => null, 'deskripsi' => null],
        ];

        foreach ($sektor as $s) {
            Sektor::firstOrCreate(
                ['nama_wilayah' => $s['nama_wilayah']],
                $s
            );
        }
    }
}
