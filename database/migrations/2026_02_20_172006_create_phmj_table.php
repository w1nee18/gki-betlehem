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
        Schema::create('phmj', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50);
            $table->unsignedBigInteger('id_phmj_jabatan');
            $table->date('periode_mulai');
            $table->date('periode_selesai')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('status', 50);
            $table->timestamps();

            $table->foreign('id_phmj_jabatan')
                ->references('id')
                ->on('phmj_jabatan')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phmj');
    }
};