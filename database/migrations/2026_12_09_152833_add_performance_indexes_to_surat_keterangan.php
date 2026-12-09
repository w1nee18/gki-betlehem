<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('surat_keterangan')) {
            Schema::table('surat_keterangan', function (Blueprint $table) {
                $table->index(['status', 'jenis_surat'], 'idx_sk_status_jenis');
                $table->index('tanggal_pengajuan', 'idx_sk_tgl_pengajuan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('surat_keterangan')) {
            Schema::table('surat_keterangan', function (Blueprint $table) {
                $table->dropIndex('idx_sk_status_jenis');
                $table->dropIndex('idx_sk_tgl_pengajuan');
            });
        }
    }
};