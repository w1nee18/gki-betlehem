<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('permohonan_doa');
    }

    public function down(): void
    {
        // Tabel tidak dikembalikan karena fitur ini dihapus permanen
    }
};
