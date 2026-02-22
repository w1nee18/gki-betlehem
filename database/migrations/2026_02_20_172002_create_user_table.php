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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_role');
            $table->string('nama', 50);
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->string('email', 50)->unique();
            $table->string('no_hp', 50)->nullable();
            $table->string('alamat', 50)->nullable();
            $table->string('jenis_kelamin', 50);
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('id_role')
                ->references('id')
                ->on('role')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};