<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keterangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_jemaat')->constrained('jemaat')->cascadeOnDelete();
            $table->foreignId('id_user')->nullable()->constrained('users')->nullOnDelete(); // sekretaris yg memproses
            $table->string('jenis_surat', 50); // Atestasi Keluar, Atestasi Masuk, Keterangan Aktif, Keterangan Lain
            $table->string('nomor_surat', 100)->nullable();
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_terbit')->nullable();
            $table->string('tujuan_gereja', 150)->nullable(); // untuk atestasi keluar
            $table->string('asal_gereja', 150)->nullable();   // untuk atestasi masuk
            $table->text('keterangan')->nullable();
            $table->string('status', 30)->default('Menunggu'); // Menunggu, Disetujui, Ditolak
            $table->string('catatan_verifikasi', 500)->nullable();
            $table->string('berkas_surat')->nullable(); // path PDF
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keterangan');
    }
};
