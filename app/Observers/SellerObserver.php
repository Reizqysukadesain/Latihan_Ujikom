<?php

namespace App\Observers;

use App\Models\Seller;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class SellerObserver
{
    /**
     * Jalankan otomatis saat seller baru dibuat.
     */
    public function created(Seller $seller)
    {
        $id = $seller->id;

        /**
         * ==========================
         * 1️⃣ Buat tabel jenis_{id}
         * ==========================
         */


        /**
         * ==========================
         * 2️⃣ Buat tabel produk_{id}
         * ==========================
         */
        Schema::create("produk_{$id}", function (Blueprint $table) use ($id) {
            $table->id();
            $table->string('gambar')->nullable();
            $table->string('nama_produk');
            $table->unsignedBigInteger('id_jenis'); // foreign ke jenis_{id}
            $table->string('harga');
            $table->string('diskon')->default(0);
            $table->string('harga_setelah_diskon')->nullable();
            $table->string('stok')->default(0);
            $table->string('ditambahkan_oleh')->nullable();
            $table->timestamps();
        });

        /**
         * ==========================
         * 3️⃣ Buat tabel transaksi_{id}
         * ==========================
         */
        Schema::create("transaksi_{$id}", function (Blueprint $table) use ($id) {
            $table->string('id_transaksi')->primary();
            $table->unsignedBigInteger('id_produk'); // FK ke produk_{id}
            $table->unsignedBigInteger('id_buyer');
            $table->string('nama_akun_buyer');
            $table->string('nama_buyer');
            $table->string('alamat');
            $table->unsignedBigInteger('id_seller')->default($id); // FK ke sellers
            $table->unsignedBigInteger('id_admin')->nullable(); // FK ke admins
            $table->string('jumlah');
            $table->string('total');
            $table->string('tanggal');
            $table->timestamps();
        });

        /**
         * ==========================
         * 4️⃣ Tambahkan Foreign Key
         * ==========================
         */
        // Produk -> Jenis
        Schema::table("produk_{$id}", function (Blueprint $table) use ($id) {
            $table->foreign('id_jenis')
                  ->references('id')
                  ->on("jenis")
                  ->cascadeOnDelete();
        });

        // Transaksi -> Produk
        Schema::table("transaksi_{$id}", function (Blueprint $table) use ($id) {
            $table->foreign('id_produk')
                  ->references('id')
                  ->on("produk_{$id}")
                  ->cascadeOnDelete();
        });

        // Transaksi -> Seller
        Schema::table("transaksi_{$id}", function (Blueprint $table) {
            $table->foreign('id_seller')
                  ->references('id')
                  ->on('sellers')
                  ->cascadeOnDelete();
        });

        // Transaksi -> Admin
        Schema::table("transaksi_{$id}", function (Blueprint $table) {
            $table->foreign('id_admin')
                  ->references('id')
                  ->on('admins')
                  ->nullOnDelete();
        });

        // Transaksi -> Buyer
        Schema::table("transaksi_{$id}", function (Blueprint $table) {
            $table->foreign('id_buyer')
                  ->references('id')
                  ->on('buyers')
                  ->cascadeOnDelete();
        });
    }

    /**
     * Jalankan otomatis saat seller dihapus.
     * Supaya tabel-tabel miliknya ikut dihapus.
     */
    public function deleted(Seller $seller)
    {
        $id = $seller->id;

        // Urutan penting: hapus tabel yang punya foreign key dulu
        Schema::dropIfExists("transaksi_{$id}");
        Schema::dropIfExists("produk_{$id}");

    }
}
