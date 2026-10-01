<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom berkas upload mandiri jemaat (bukti sakramen lama)
        Schema::table('jemaat', function (Blueprint $table) {
            $table->string('berkas_baptis', 255)->nullable()->after('tanggal_baptis');
            $table->string('berkas_sidi',   255)->nullable()->after('tanggal_sidi');
        });

        // Kolom berkas resmi (di-generate oleh sekretaris pasca verifikasi)
        Schema::table('pengajuan_sakramen', function (Blueprint $table) {
            $table->string('nomor_sertifikat', 100)->nullable()->after('catatan_verifikasi');
            $table->string('berkas_resmi',     255)->nullable()->after('nomor_sertifikat');
        });
    }

    public function down(): void
    {
        Schema::table('jemaat', function (Blueprint $table) {
            $table->dropColumn(['berkas_baptis', 'berkas_sidi']);
        });

        Schema::table('pengajuan_sakramen', function (Blueprint $table) {
            $table->dropColumn(['nomor_sertifikat', 'berkas_resmi']);
        });
    }
};
