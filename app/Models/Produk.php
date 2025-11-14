<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'gambar',
        'nama_produk',
        'id_jenis',
        'id_seller',
        'harga',
        'diskon',
        'harga_setelah_diskon',
        'stok',
        'ditambahkan_oleh'
    ];

    public function jenis() {

        return $this->belongsTo(Jenis::class, 'id_jenis', 'id');

    }

     public function seller() {

        return $this->belongsTo(Seller::class, 'id_seller', 'id');

    }
}
