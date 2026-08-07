<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom id_jemaat ke tabel phmj agar pelayan gereja
     * dapat terhubung ke data anggota jemaat yang terdaftar.
     * Nullable agar data phmj lama tidak terpengaruh (Opsi A).
     */
    public function up(): void
    {
        Schema::table('phmj', function (Blueprint $table) {
            $table->unsignedBigInteger('id_jemaat')->nullable()->after('id');

            $table->foreign('id_jemaat')
                ->references('id')
                ->on('jemaat')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('phmj', function (Blueprint $table) {
            $table->dropForeign(['id_jemaat']);
            $table->dropColumn('id_jemaat');
        });
    }
};
