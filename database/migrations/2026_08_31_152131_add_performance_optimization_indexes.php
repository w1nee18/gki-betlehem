<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jemaat', function (Blueprint $table) {
            $table->index('nama', 'idx_jemaat_nama');
            $table->index('status_keanggotaan', 'idx_jemaat_status');
            $table->index(['id_sektor', 'status_keanggotaan'], 'idx_jemaat_sektor_status');
        });

        Schema::table('phmj', function (Blueprint $table) {
            $table->index('nama', 'idx_phmj_nama');
            $table->index('status', 'idx_phmj_status');
        });

        Schema::table('konten', function (Blueprint $table) {
            $table->index('status', 'idx_konten_status');
            $table->index('jenis_konten', 'idx_konten_jenis');
            $table->index(['status', 'created_at'], 'idx_konten_status_created');
        });

        Schema::table('kebaktian', function (Blueprint $table) {
            $table->index('jenis_kebaktian', 'idx_kebaktian_jenis');
        });
    }

    public function down(): void
    {
        Schema::table('jemaat', function (Blueprint $table) {
            $table->dropIndex('idx_jemaat_nama');
            $table->dropIndex('idx_jemaat_status');
            $table->dropIndex('idx_jemaat_sektor_status');
        });

        Schema::table('phmj', function (Blueprint $table) {
            $table->dropIndex('idx_phmj_nama');
            $table->dropIndex('idx_phmj_status');
        });

        Schema::table('konten', function (Blueprint $table) {
            $table->dropIndex('idx_konten_status');
            $table->dropIndex('idx_konten_jenis');
            $table->dropIndex('idx_konten_status_created');
        });

        Schema::table('kebaktian', function (Blueprint $table) {
            $table->dropIndex('idx_kebaktian_jenis');
        });
    }
};
