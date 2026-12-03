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
    Schema::create('pesan_whatsapps', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pesanan_id')->nullable()->constrained('pesanans')->nullOnDelete();

        // pesanan_dibuat, pembayaran_lunas, pesanan_dikirim, uji
        $table->string('jenis', 30);

        $table->string('tujuan', 20);
        $table->text('isi');

        $table->boolean('berhasil')->default(false);
        $table->string('fonnte_id', 50)->nullable();
        $table->string('alasan')->nullable();

        $table->timestamps();

        $table->index(['pesanan_id', 'jenis']);
        $table->index(['tujuan', 'created_at']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesan_whatsapps');
    }
};
