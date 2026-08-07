<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sesuaikan tabel kebaktian dengan ERD:
     * 1. Ganti kolom sektor (varchar) menjadi id_sektor (FK ? sektor)
     * 2. Tambah kolom id_jemaat (FK ? jemaat) sebagai tuan rumah kebaktian
     *
     * Proses migrasi kolom sektor:
     * Step 1: Seed data sektor dari config ke tabel sektor
     * Step 2: Tambah kolom id_sektor (nullable sementara)
     * Step 3: Mapping data lama: update id_sektor berdasarkan nama sektor yang cocok
     * Step 4: Hapus old indexes berbasis kolom sektor string
     * Step 5: Drop kolom sektor (string lama)
     * Step 6: Tambah FK + index baru pada id_sektor
     * Step 7: Tambah kolom id_jemaat (FK ? jemaat, nullable)
     */
    public function up(): void
    {
        // Step 1: Seed sektor dari config jika belum ada
        $sektorConfig = config('church.sektor', []);
        foreach ($sektorConfig as $nama) {
            DB::table('sektor')->insertOrIgnore([
                'nama_wilayah' => $nama,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        // Step 2: Tambah kolom id_sektor (nullable dulu untuk proses migrasi)
        Schema::table('kebaktian', function (Blueprint $table) {
            $table->unsignedBigInteger('id_sektor')->nullable()->after('id_user');
        });

        // Step 3: Mapping data lama ke FK berdasarkan nama sektor
        DB::statement('
            UPDATE kebaktian k
            LEFT JOIN sektor s ON s.nama_wilayah = k.sektor
            SET k.id_sektor = s.id
        ');

        // Step 4: Hapus old indexes berbasis kolom sektor string (jika ada)
        $existingIndexes = collect(DB::select("SHOW INDEX FROM kebaktian"))->pluck('Key_name')->unique()->toArray();
        Schema::table('kebaktian', function (Blueprint $table) use ($existingIndexes) {
            if (in_array('idx_kebaktian_sektor', $existingIndexes)) {
                $table->dropIndex('idx_kebaktian_sektor');
            }
            if (in_array('idx_kebaktian_tanggal_sektor', $existingIndexes)) {
                $table->dropIndex('idx_kebaktian_tanggal_sektor');
            }
        });

        // Step 5: Drop kolom sektor lama (string)
        Schema::table('kebaktian', function (Blueprint $table) {
            $table->dropColumn('sektor');
        });

        // Step 6: Tambah FK + index baru pada id_sektor
        Schema::table('kebaktian', function (Blueprint $table) {
            $table->foreign('id_sektor')
                ->references('id')
                ->on('sektor')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->index('id_sektor', 'idx_kebaktian_id_sektor');
            $table->index(['tanggal_kebaktian', 'id_sektor'], 'idx_kebaktian_tanggal_sektor_fk');
        });

        // Step 7: Tambah id_jemaat (tuan rumah kebaktian) sesuai ERD FK4
        Schema::table('kebaktian', function (Blueprint $table) {
            $table->unsignedBigInteger('id_jemaat')->nullable()->after('id_sektor');

            $table->foreign('id_jemaat')
                ->references('id')
                ->on('jemaat')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        // Hapus id_jemaat
        Schema::table('kebaktian', function (Blueprint $table) {
            $table->dropForeign(['id_jemaat']);
            $table->dropColumn('id_jemaat');
        });

        // Kembalikan sektor string dari id_sektor
        Schema::table('kebaktian', function (Blueprint $table) {
            $table->dropForeign(['id_sektor']);
            $table->dropIndex('idx_kebaktian_id_sektor');
            $table->dropIndex('idx_kebaktian_tanggal_sektor_fk');
        });

        Schema::table('kebaktian', function (Blueprint $table) {
            $table->string('sektor', 50)->nullable()->after('id_sektor');
        });

        DB::statement('
            UPDATE kebaktian k
            LEFT JOIN sektor s ON s.id = k.id_sektor
            SET k.sektor = s.nama_wilayah
        ');

        Schema::table('kebaktian', function (Blueprint $table) {
            $table->dropColumn('id_sektor');
        });

        // Kembalikan indexes lama
        Schema::table('kebaktian', function (Blueprint $table) {
            $table->index('sektor', 'idx_kebaktian_sektor');
            $table->index(['tanggal_kebaktian', 'sektor'], 'idx_kebaktian_tanggal_sektor');
        });
    }
};
