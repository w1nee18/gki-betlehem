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
        Schema::create('kebaktian_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_kebaktian');
            $table->integer('total_jemaat')->default(0);
            $table->integer('jumlah_pria')->default(0);
            $table->integer('jumlah_wanita')->default(0);
            $table->integer('jumlah_anak')->default(0);
            $table->decimal('persembahan', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('id_kebaktian')
                ->references('id')
                ->on('kebaktian')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kebaktian_detail');
    }
};