<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'id_transaksi',
        'id_produk',
        'id_buyer',
        'nama_akun_buyer',
        'nama_buyer',
        'alamat',
        'id_seller',
        'id_admin',
        'jumlah',
        'total',
        'tanggal'
    ];
    protected $primaryKey = 'id_transaksi';
    public $incrementing = false;
    protected $keyType = 'string';


    public function produk() {

        return $this->belongsTo(Produk::class, 'id_produk', 'id');

    }
    public function buyer() {

        return $this->belongsTo(Buyer::class, 'id_buyer', 'id');

    }
    public function seller() {

        return $this->belongsTo(Seller::class, 'id_seller', 'id');

    }
    public function admin() {

        return $this->belongsTo(Admin::class, 'id_admin', 'id');

    }
}
