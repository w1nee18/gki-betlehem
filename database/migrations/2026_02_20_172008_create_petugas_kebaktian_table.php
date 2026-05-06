<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('petugas_kebaktian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_kebaktian');
            $table->unsignedBigInteger('id_phmj');
            $table->string('pelayanan', 50);
            $table->timestamps();

            $table->foreign('id_kebaktian')
                ->references('id')
                ->on('kebaktian')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_phmj')
                ->references('id')
                ->on('phmj')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petugas_kebaktian');
    }
};


