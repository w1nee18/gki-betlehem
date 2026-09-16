<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Modifikasi enum status_keanggotaan di tabel jemaat.
     * Menambahkan nilai 'Menunggu Verifikasi' dan 'Ditolak'
     * untuk mendukung alur registrasi mandiri jemaat.
     *
     * Nilai existing ('Aktif', 'Tidak Aktif', 'Pindah', 'Meninggal') dipertahankan.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE jemaat MODIFY COLUMN status_keanggotaan ENUM(
            'Menunggu Verifikasi',
            'Aktif',
            'Ditolak',
            'Tidak Aktif',
            'Pindah',
            'Meninggal'
        ) NOT NULL DEFAULT 'Aktif'");
    }

    public function down(): void
    {
        // Revert ke enum lama — data dengan nilai baru akan error jika ada
        DB::statement("ALTER TABLE jemaat MODIFY COLUMN status_keanggotaan ENUM(
            'Aktif',
            'Tidak Aktif',
            'Pindah',
            'Meninggal'
        ) NOT NULL DEFAULT 'Aktif'");
    }
};
