<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('petugas_kebaktian', function (Blueprint $table) {
            // Allow id_phmj to be null (for manual/non-PHMJ officers)
            $table->unsignedBigInteger('id_phmj')->nullable()->change();
            // Add name for non-PHMJ officers
            $table->string('nama_petugas', 100)->nullable()->after('id_phmj');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('petugas_kebaktian', function (Blueprint $table) {
            $table->dropColumn('nama_petugas');
            $table->unsignedBigInteger('id_phmj')->nullable(false)->change();
        });
    }
};
