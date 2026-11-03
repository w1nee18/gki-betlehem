<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan pemisahan status_akun, catatan_verifikasi, dan tracking tindak lanjut sakramen pada jemaat.
     */
    public function up(): void
    {
        Schema::table('jemaat', function (Blueprint $table) {
            $table->enum('status_akun', [
                'Belum Ada Akun',
                'Menunggu Verifikasi',
                'Aktif',
                'Ditolak'
            ])->default('Belum Ada Akun')->after('id_user');

            $table->text('catatan_verifikasi')->nullable()->after('status_akun');
            $table->date('tindak_lanjut_baptis')->nullable()->after('status_baptis');
            $table->date('tindak_lanjut_sidi')->nullable()->after('status_sidi');
        });

        // Set status_akun untuk jemaat yang sudah memiliki akun
        DB::table('jemaat')
            ->whereNotNull('id_user')
            ->update(['status_akun' => 'Aktif']);
    }

    public function down(): void
    {
        Schema::table('jemaat', function (Blueprint $table) {
            $table->dropColumn([
                'status_akun',
                'catatan_verifikasi',
                'tindak_lanjut_baptis',
                'tindak_lanjut_sidi',
            ]);
        });
    }
};

