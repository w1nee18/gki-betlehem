<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete(); // pembuat
            $table->string('nama_kegiatan', 150);
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('tempat', 150)->nullable();
            $table->unsignedInteger('kuota')->nullable();
            $table->string('status', 30)->default('Pendaftaran Dibuka'); // Pendaftaran Dibuka, Ditutup, Selesai
            $table->string('poster')->nullable(); // path gambar poster
            $table->timestamps();
        });

        Schema::create('pendaftaran_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kegiatan')->constrained('kegiatan')->cascadeOnDelete();
            $table->foreignId('id_jemaat')->constrained('jemaat')->cascadeOnDelete();
            $table->date('tanggal_daftar');
            $table->string('status', 30)->default('Terdaftar'); // Terdaftar, Dibatalkan
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['id_kegiatan', 'id_jemaat']); // prevent double registration
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_kegiatan');
        Schema::dropIfExists('kegiatan');
    }
};
