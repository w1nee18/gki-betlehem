<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users'); // pembuat (sekretaris)
            $table->string('nama_event');
            $table->text('deskripsi')->nullable();
            $table->dateTime('tanggal_mulai');
            $table->dateTime('tanggal_selesai')->nullable();
            $table->string('tempat')->nullable();
            $table->integer('kuota')->nullable(); // null = tanpa batas kuota
            $table->string('foto')->nullable();
            $table->enum('status', ['Draft', 'Publish', 'Selesai'])->default('Draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
