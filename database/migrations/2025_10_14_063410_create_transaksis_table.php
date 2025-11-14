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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->string('id_transaksi')->primary();
            $table->foreignId('id_produk')->constrained('produks')->onDelete('cascade');
            $table->foreignId('id_buyer')->constrained('buyers')->onDelete('cascade');
            $table->string('nama_akun_buyer');
            $table->string('nama_buyer');
            $table->string('alamat');
            $table->foreignId('id_seller')->constrained('sellers')->onDelete('cascade');
            $table->foreignId('id_admin')->constrained('admins')->onDelete('cascade');
            $table->string('jumlah');
            $table->string('total');
            $table->string('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
