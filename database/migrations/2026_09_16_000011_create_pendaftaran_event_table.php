<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_event', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_event')->constrained('events')->cascadeOnDelete();
            $table->foreignId('id_jemaat')->constrained('jemaat');
            $table->dateTime('tanggal_daftar');
            $table->enum('status_kehadiran', ['Terdaftar', 'Hadir', 'Tidak Hadir'])->default('Terdaftar');
            $table->timestamps();

            // Mencegah jemaat mendaftar event yang sama lebih dari sekali
            $table->unique(['id_event', 'id_jemaat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_event');
    }
};
