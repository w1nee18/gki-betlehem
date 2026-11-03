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
            ['nama_kategori' => 'Persembahan Ibadah Minggu', 'jenis' => 'Pemasukan', 'is_persembahan' => true, 'deskripsi' => 'Kolekte persembahan dari ibadah hari Minggu'],
            ['nama_kategori' => 'Persembahan Umum', 'jenis' => 'Pemasukan', 'is_persembahan' => true, 'deskripsi' => 'Persembahan ibadah umum dan kebaktian jemaat'],
            ['nama_kategori' => 'Persepuluhan', 'jenis' => 'Pemasukan', 'is_persembahan' => true, 'deskripsi' => 'Persembahan persepuluhan jemaat'],
            ['nama_kategori' => 'Persembahan Syukur', 'jenis' => 'Pemasukan', 'is_persembahan' => true, 'deskripsi' => 'Persembahan syukur keluarga/pribadi jemaat'],
            ['nama_kategori' => 'Persembahan Kategorial (PAR/PAM/PW/PKB)', 'jenis' => 'Pemasukan', 'is_persembahan' => true, 'deskripsi' => 'Persembahan dari persekutuan kategorial'],
            ['nama_kategori' => 'Donasi Khusus & Pembangunan', 'jenis' => 'Pemasukan', 'is_persembahan' => false, 'deskripsi' => 'Sumbangan pembangunan fasilitas gereja'],

            // Pengeluaran
            ['nama_kategori' => 'Listrik dan Air', 'jenis' => 'Pengeluaran', 'is_persembahan' => false, 'deskripsi' => 'Biaya utilitas listrik, air, dan kebersihan gereja'],
            ['nama_kategori' => 'Perlengkapan', 'jenis' => 'Pengeluaran', 'is_persembahan' => false, 'deskripsi' => 'Pengadaan perlengkapan ibadah dan kantor'],
            ['nama_kategori' => 'Operasional Gereja', 'jenis' => 'Pengeluaran', 'is_persembahan' => false, 'deskripsi' => 'Internet, ATK kantor gereja, konsumsi'],
            ['nama_kategori' => 'Pemeliharaan Gedung & Fasilitas', 'jenis' => 'Pengeluaran', 'is_persembahan' => false, 'deskripsi' => 'Perbaikan dan perawatan sarana prasarana'],
            ['nama_kategori' => 'Pelayanan Diakonia & Kasih', 'jenis' => 'Pengeluaran', 'is_persembahan' => false, 'deskripsi' => 'Bantuan sosial kepada jemaat yang membutuhkan'],
            ['nama_kategori' => 'Honorarium & Transport Pelayan', 'jenis' => 'Pengeluaran', 'is_persembahan' => false, 'deskripsi' => 'Dukungan pelayanan firman, pemusik, dan liturgos'],
            ['nama_kategori' => 'Kegiatan Hari Raya Gerejawi', 'jenis' => 'Pengeluaran', 'is_persembahan' => false, 'deskripsi' => 'Anggaran perayaan Natal, Paskah, dan HUT GKI'],
        ];

        foreach ($kategoriList as $kat) {
            KategoriKeuangan::firstOrCreate(
                ['nama_kategori' => $kat['nama_kategori']],
                $kat
            );
        }
    }
}
