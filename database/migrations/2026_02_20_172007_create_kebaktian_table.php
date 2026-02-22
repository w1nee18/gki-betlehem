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
        Schema::create('kebaktian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user');
            $table->dateTime('tanggal_kebaktian');
            $table->string('deskripsi', 255)->nullable();
            $table->string('tempat_kebaktian', 50);
            $table->string('sektor', 50)->nullable();
            $table->unsignedBigInteger('id_kategorial');
            $table->timestamps();

            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_kategorial')
                ->references('id')
                ->on('kategorial')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kebaktian');
    }
};