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
        Schema::create('pembayaran', function (Blueprint $table) {

            $table->id();

            // Relasi ke tabel rental
            $table->unsignedBigInteger('id_rental');
            $table->foreign('id_rental')
                ->references('id')
                ->on('rental')
                ->onDelete('cascade');

            $table->string('metode_pembayaran'); // contoh: transfer, cash, qris
            $table->decimal('jumlah_bayar', 15, 2)->default(0);

            $table->date('tanggal_bayar');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
