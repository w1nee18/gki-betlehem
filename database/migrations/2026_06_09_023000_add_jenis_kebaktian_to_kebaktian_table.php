<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom jenis_kebaktian ke tabel kebaktian.
     * Kolom ini mendefinisikan tipe/jenis kebaktian,
     * contoh: "Kebaktian Minggu", "Kebaktian Pemuda", "Kebaktian Anak", dll.
     */
    public function up(): void
    {
        Schema::table('kebaktian', function (Blueprint $table) {
            $table->string('jenis_kebaktian', 50)->nullable()->after('id_user');
        });
    }

    /**
     * Rollback: hapus kolom jenis_kebaktian.
     */
    public function down(): void
    {
        Schema::table('kebaktian', function (Blueprint $table) {
            $table->dropColumn('jenis_kebaktian');
        });
    }
};
