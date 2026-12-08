<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('migration_logs')) {
            Schema::create('migration_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
                $table->string('modul', 50);
                $table->string('nama_modul', 100);
                $table->string('mode', 20)->default('insert');
                $table->string('nama_file');
                $table->string('file_sumber')->nullable();
                $table->string('file_error')->nullable();
                $table->integer('total_baris')->default(0);
                $table->integer('jumlah_sukses')->default(0);
                $table->integer('jumlah_gagal')->default(0);
                $table->string('status', 30)->default('Sukses');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('migration_logs');
    }
};
