<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel sektor untuk menyimpan data wilayah pelayanan gereja.
     */
    public function up(): void
    {
        Schema::create('sektor', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wilayah', 100)->unique();
            $table->string('kategori_wilayah', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sektor');
    }
};
