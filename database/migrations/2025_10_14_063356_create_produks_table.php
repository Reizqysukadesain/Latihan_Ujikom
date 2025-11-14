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
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('gambar');
            $table->string('nama_produk');
            $table->foreignId('id_jenis')->constrained('jenis')->onDelete('cascade');
            $table->foreignId('id_seller')->constrained('sellers')->onDelete('cascade');
            $table->string('harga');
            $table->string('diskon');
            $table->string('harga_setelah_diskon');
            $table->string('stok');
            $table->string('ditambahkan_oleh');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
