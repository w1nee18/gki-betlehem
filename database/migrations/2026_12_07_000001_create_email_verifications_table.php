<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom email_verified_at pada tabel users dan buat tabel
     * email_verifications untuk penyimpanan kode OTP verifikasi email.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'email_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            });

            // Akun yang sudah ada sebelumnya dianggap sudah terverifikasi agar tidak terkunci
            DB::table('users')->whereNull('email_verified_at')->update([
                'email_verified_at' => now(),
            ]);
        }

        if (!Schema::hasTable('email_verifications')) {
            Schema::create('email_verifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
                $table->string('email', 100);
                $table->string('otp_code', 10);
                $table->timestamp('expires_at');
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();

                $table->index(['id_user', 'otp_code']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('email_verifications');

        if (Schema::hasColumn('users', 'email_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('email_verified_at');
            });
        }
    }
};

