<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update tabel kebaktian
        Schema::table('kebaktian', function (Blueprint $table) {
            if (!Schema::hasColumn('kebaktian', 'nama_kebaktian')) {
                $table->string('nama_kebaktian', 150)->nullable()->after('jenis_kebaktian');
            }
            if (!Schema::hasColumn('kebaktian', 'status')) {
                $table->enum('status', ['Terjadwal', 'Selesai'])->default('Terjadwal')->after('tanggal_kebaktian');
            }
        });

        // Update data lama: set status 'Selesai' untuk kebaktian yang tanggalnya sudah lewat
        DB::table('kebaktian')
            ->where('tanggal_kebaktian', '<=', now())
            ->where('status', 'Terjadwal')
            ->update(['status' => 'Selesai']);

        // Set nama_kebaktian default dari jenis_kebaktian jika masih kosong
        DB::table('kebaktian')
            ->whereNull('nama_kebaktian')
            ->update([
                'nama_kebaktian' => DB::raw("COALESCE(NULLIF(jenis_kebaktian, ''), NULLIF(deskripsi, ''), 'Kebaktian Jemaat')")
            ]);

        // 2. Update tabel kategori_keuangan
        Schema::table('kategori_keuangan', function (Blueprint $table) {
            if (!Schema::hasColumn('kategori_keuangan', 'is_persembahan')) {
                $table->boolean('is_persembahan')->default(false)->after('jenis');
            }
        });

        // Tandai kategori yang berbau persembahan sebagai is_persembahan = true
        DB::table('kategori_keuangan')
            ->where('jenis', 'Pemasukan')
            ->where(function ($q) {
                $q->where('nama_kategori', 'like', '%Persembahan%')
                  ->orWhere('nama_kategori', 'like', '%Kolekte%')
                  ->orWhere('nama_kategori', 'like', '%Syukur%')
                  ->orWhere('nama_kategori', 'like', '%Persepuluhan%');
            })
            ->update(['is_persembahan' => true]);

        // 3. Update tabel keuangan
        Schema::table('keuangan', function (Blueprint $table) {
            if (!Schema::hasColumn('keuangan', 'id_kebaktian')) {
                $table->foreignId('id_kebaktian')
                    ->nullable()
                    ->after('id_kategori_keuangan')
                    ->constrained('kebaktian')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('keuangan', function (Blueprint $table) {
            if (Schema::hasColumn('keuangan', 'id_kebaktian')) {
                $table->dropForeign(['id_kebaktian']);
                $table->dropColumn('id_kebaktian');
            }
        });

        Schema::table('kategori_keuangan', function (Blueprint $table) {
            if (Schema::hasColumn('kategori_keuangan', 'is_persembahan')) {
                $table->dropColumn('is_persembahan');
            }
        });

        Schema::table('kebaktian', function (Blueprint $table) {
            if (Schema::hasColumn('kebaktian', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('kebaktian', 'nama_kebaktian')) {
                $table->dropColumn('nama_kebaktian');
            }
        });
    }
};

