<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sektor', function (Blueprint $table) {
            $table->foreignId('id_phmj')
                  ->nullable()
                  ->after('deskripsi')
                  ->constrained('phmj')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sektor', function (Blueprint $table) {
            $table->dropForeign(['id_phmj']);
            $table->dropColumn('id_phmj');
        });
    }
};
