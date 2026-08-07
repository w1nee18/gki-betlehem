<?php

/**
 * Konfigurasi GKI Betlehem — Konstanta Gereja
 *
 * File ini menjadi single source of truth untuk nilai-nilai yang
 * digunakan di seluruh aplikasi (controllers, Livewire, Blade).
 *
 * Cara mengakses:
 *   config('church.sektor')
 *   config('church.jenis_konten')
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Daftar Sektor Pelayanan
    |--------------------------------------------------------------------------
    | CATATAN: Data sektor sudah dipindahkan ke tabel database `sektor`.
    | Gunakan Sektor::all() atau Sektor::orderBy('nama_wilayah')->get() untuk mengambil data.
    | Array di bawah hanya digunakan saat migrasi pertama kali (seed data awal).
    */
    'sektor' => [
        'Betania',
        'Galilea',
        'Moria',
        'Kalvari',
        'Sikhem',
    ],

    /*
    |--------------------------------------------------------------------------
    | Jenis Konten Publikasi
    |--------------------------------------------------------------------------
    | Digunakan di: KontenController, KontenList, DownloadController,
    |               konten blade, downloads blade.
    */
    'jenis_konten' => [
        'Warta Jemaat',
        'Tata Ibadah',
        'Kegiatan',
        'Formulir Lainnya',
        'Berita',
    ],

    /*
    |--------------------------------------------------------------------------
    | Status Konten
    |--------------------------------------------------------------------------
    */
    'status_konten' => [
        'draft',
        'publish',
    ],

    /*
    |--------------------------------------------------------------------------
    | Status PHMJ
    |--------------------------------------------------------------------------
    */
    'status_phmj' => [
        'Aktif',
        'Tidak Aktif',
    ],

];
