<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel jemaat untuk menyimpan data anggota jemaat gereja.
     */
    public function up(): void
    {
        Schema::create('jemaat', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_sektor');
            $table->string('nik', 16)->unique()->nullable();
            $table->string('nama', 100);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('alamat', 255)->nullable();
            $table->string('no_tlp', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('foto', 255)->nullable();
            $table->enum('status_perkawinan', ['Belum Menikah', 'Menikah', 'Cerai', 'Janda', 'Duda'])->nullable();
            $table->enum('status_keanggotaan', ['Aktif', 'Tidak Aktif', 'Pindah', 'Meninggal'])->default('Aktif');
            $table->date('tanggal_bergabung')->nullable();
            $table->boolean('status_baptis')->default(false);
            $table->date('tanggal_baptis')->nullable();
            $table->boolean('status_sidi')->default(false);
            $table->date('tanggal_sidi')->nullable();
            $table->string('pekerjaan', 100)->nullable();
            $table->string('pendidikan_terakhir', 50)->nullable();
            $table->timestamps();

            $table->foreign('id_sektor')
                ->references('id')
                ->on('sektor')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jemaat');
    }
};
