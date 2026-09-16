<?php

namespace Database\Seeders;

use App\Models\KategoriKeuangan;
use Illuminate\Database\Seeder;

class KategoriKeuanganSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriList = [
            // Pemasukan
            ['nama_kategori' => 'Persembahan Ibadah Minggu', 'jenis' => 'Pemasukan', 'deskripsi' => 'Kolekte persembahan dari ibadah hari Minggu'],
            ['nama_kategori' => 'Perpuluhan', 'jenis' => 'Pemasukan', 'deskripsi' => 'Persembahan perpuluhan jemaat'],
            ['nama_kategori' => 'Persembahan Syukur', 'jenis' => 'Pemasukan', 'deskripsi' => 'Persembahan syukur keluarga/pribadi jemaat'],
            ['nama_kategori' => 'Persembahan Kategorial (PAR/PAM/PW/PKB)', 'jenis' => 'Pemasukan', 'deskripsi' => 'Persembahan dari persekutuan kategorial'],
            ['nama_kategori' => 'Donasi Khusus & Pembangunan', 'jenis' => 'Pemasukan', 'deskripsi' => 'Sumbangan pembangunan fasilitas gereja'],

            // Pengeluaran
            ['nama_kategori' => 'Operasional Gereja', 'jenis' => 'Pengeluaran', 'deskripsi' => 'Listrik, air, internet, ATK kantor gereja'],
            ['nama_kategori' => 'Pemeliharaan Gedung & Fasilitas', 'jenis' => 'Pengeluaran', 'deskripsi' => 'Perbaikan dan perawatan sarana prasarana'],
            ['nama_kategori' => 'Pelayanan Diakonia & Kasih', 'jenis' => 'Pengeluaran', 'deskripsi' => 'Bantuan sosial kepada jemaat yang membutuhkan'],
            ['nama_kategori' => 'Honorarium & Transport Pelayan', 'jenis' => 'Pengeluaran', 'deskripsi' => 'Dukungan pelayanan firman, pemusik, dan liturgos'],
            ['nama_kategori' => 'Kegiatan Hari Raya Gerejawi', 'jenis' => 'Pengeluaran', 'deskripsi' => 'Anggaran perayaan Natal, Paskah, dan HUT GKI'],
        ];

        foreach ($kategoriList as $kat) {
            KategoriKeuangan::firstOrCreate(
                ['nama_kategori' => $kat['nama_kategori']],
                $kat
            );
        }
    }
}
