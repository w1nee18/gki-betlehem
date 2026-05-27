<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah composite index untuk query laporan kebaktian.
     * Mempercepat filtering WHERE tanggal_kebaktian BETWEEN ... AND sektor = ?
     */
    public function up(): void
    {
        Schema::table('kebaktian', function (Blueprint $table) {
            // Index single kolom untuk filter individual
            $table->index('tanggal_kebaktian', 'idx_kebaktian_tanggal');
            $table->index('sektor', 'idx_kebaktian_sektor');

            // Composite index untuk query laporan (tanggal + sektor)
            $table->index(['tanggal_kebaktian', 'sektor'], 'idx_kebaktian_tanggal_sektor');
        });
    }

    /**
     * Rollback: hapus semua index yang ditambahkan.
     */
    public function down(): void
    {
        Schema::table('kebaktian', function (Blueprint $table) {
            $table->dropIndex('idx_kebaktian_tanggal');
            $table->dropIndex('idx_kebaktian_sektor');
            $table->dropIndex('idx_kebaktian_tanggal_sektor');
        });
    }
};
