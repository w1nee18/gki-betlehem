<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan_doa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_jemaat')->nullable()->constrained('jemaat'); // null jika benar-benar anonim
            $table->boolean('is_anonim')->default(false);
            $table->string('kategori')->nullable();
            $table->text('isi_permohonan');
            $table->enum('status', ['Baru', 'Didoakan', 'Selesai'])->default('Baru');
            $table->boolean('is_publik')->default(false);
            $table->dateTime('tanggal_pengajuan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_doa');
    }
};
