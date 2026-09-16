<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_sakramen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_jemaat')->constrained('jemaat');
            $table->foreignId('id_user')->nullable()->constrained('users'); // verifikator (sekretaris)
            $table->enum('jenis_sakramen', ['Baptis', 'Sidi', 'Pernikahan', 'Pemakaman']);
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_pelaksanaan')->nullable();
            $table->string('tempat')->nullable();
            $table->enum('status', ['Menunggu Verifikasi', 'Disetujui', 'Ditolak'])->default('Menunggu Verifikasi');
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_sakramen');
    }
};
