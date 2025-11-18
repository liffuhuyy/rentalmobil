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
        Schema::create('rental', function (Blueprint $table) {

            $table->id();

            // Relasi ke tabel users
            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            // Relasi ke tabel kendaraan / produk
            $table->unsignedBigInteger('id_produk');
            $table->foreign('id_produk')
                ->references('id')
                ->on('kendaraan') // kalau nama tabel kamu "produk", ubah ke "produk"
                ->onDelete('cascade');

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            $table->decimal('total_harga', 15, 2)->default(0);

            // Status sewa
            $table->enum('status_sewa', ['tersedia', 'pending', 'disewa'])
                ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental');
    }
};
