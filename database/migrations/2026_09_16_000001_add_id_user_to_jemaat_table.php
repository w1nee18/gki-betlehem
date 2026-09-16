<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom id_user (nullable) ke tabel jemaat
     * untuk mendukung fitur login self-service jemaat.
     */
    public function up(): void
    {
        Schema::table('jemaat', function (Blueprint $table) {
            $table->foreignId('id_user')
                ->nullable()
                ->after('id_sektor')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('jemaat', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            $table->dropColumn('id_user');
        });
    }
};
