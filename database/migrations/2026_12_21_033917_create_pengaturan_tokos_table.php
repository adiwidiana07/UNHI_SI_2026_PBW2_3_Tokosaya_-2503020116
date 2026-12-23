<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengaturan_tokos', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko', 100);
            $table->string('alamat');
            $table->string('telepon', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->decimal('lintang', 10, 7);
            $table->decimal('bujur', 10, 7);
            $table->unsignedTinyInteger('zoom')->default(16);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan_tokos');
    }
};
