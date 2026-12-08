<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addIndexSafely = function (string $table, array $columns, string $indexName) {
            if (!Schema::hasTable($table)) return;
            foreach ($columns as $col) {
                if (!Schema::hasColumn($table, $col)) return;
            }
            try {
                Schema::table($table, fn (Blueprint $t) => $t->index($columns, $indexName));
            } catch (\Throwable $e) {
                // Abaikan jika index sudah ada
            }
        };

        $addIndexSafely('jemaat', ['status_keanggotaan', 'status_akun'], 'idx_jemaat_status');
        $addIndexSafely('jemaat', ['status_baptis', 'status_sidi'], 'idx_jemaat_sakramen');
        $addIndexSafely('pengajuan_sakramen', ['status'], 'idx_sakramen_status');
        $addIndexSafely('surat_keterangan', ['status'], 'idx_surat_status');
        $addIndexSafely('notifications', ['notifiable_id', 'notifiable_type', 'read_at'], 'idx_notif_unread');
    }

    public function down(): void
    {
        //
    }
};
