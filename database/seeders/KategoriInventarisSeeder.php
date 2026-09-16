<?php

namespace Database\Seeders;

use App\Models\KategoriInventaris;
use Illuminate\Database\Seeder;

class KategoriInventarisSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriList = [
            ['nama_kategori' => 'Alat Musik & Sound System', 'deskripsi' => 'Keyboard, gitar, sound system, microphone, amplifier'],
            ['nama_kategori' => 'Peralatan Multimedia & Elektronik', 'deskripsi' => 'Proyektor, PC, laptop gereja, kamera live streaming, TV'],
            ['nama_kategori' => 'Sarana & Perlengkapan Ibadah', 'deskripsi' => 'Mimbar, bejana baptis, perlengkapan perjamuan kudus, salib'],
            ['nama_kategori' => 'Perabot & Mebel Gereja', 'deskripsi' => 'Bangku jemaat, meja konsistori, lemari arsip, kursi pelayan'],
            ['nama_kategori' => 'Peralatan Kebersihan & Bangunan', 'deskripsi' => 'Genset, mesin rumput, AC, kipas angin, pompa air'],
        ];

        foreach ($kategoriList as $k) {
            KategoriInventaris::firstOrCreate(
                ['nama_kategori' => $k['nama_kategori']],
                $k
            );
        }
    }
}
