<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_sakramen', function (Blueprint $table) {
            if (!Schema::hasColumn('pengajuan_sakramen', 'detail_data')) {
                $table->json('detail_data')->nullable()->after('tempat');
            }
            if (!Schema::hasColumn('pengajuan_sakramen', 'dokumen_lampiran')) {
                $table->json('dokumen_lampiran')->nullable()->after('detail_data');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_sakramen', function (Blueprint $table) {
            $table->dropColumn(['detail_data', 'dokumen_lampiran']);
        });
    }
};
