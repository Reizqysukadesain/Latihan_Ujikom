<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Seller;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
   public function index() {
    if (!Session::has('user')) {
        return redirect()->route('login')->with('error', 'Please log in first');
    }



    $allProduk = collect();  // pake collection biar gampang merge

    $sellers = Seller::all();

    foreach ($sellers as $seller) {
        $tableName = "produk_{$seller->id}";

        if (\Schema::hasTable($tableName)) {
            $produkSeller = DB::table($tableName)->get();

            // Debug jumlah produk tiap seller
            logger("Produk seller {$seller->id}: " . $produkSeller->count());

            // Tambahkan data seller agar bisa tampil di view
            $produkSeller = $produkSeller->map(function($item) use ($seller) {
                $item->id_seller = $seller->id;
                $item->ditambahkan_oleh = $seller->username ?? 'Unknown';
                return $item;
            });

            $allProduk = $allProduk->merge($produkSeller);
        } else {
            logger("Tabel $tableName tidak ada.");
        }
    }

    // Debug total produk gabungan
    logger("Total produk gabungan: " . $allProduk->count());

    $produk = $allProduk->sortByDesc('created_at')->take(8);


    return view('beranda', compact('produk'));
}

public function upgradeToSeller(Request $request)
    {
        // Ambil buyer dari session
        $buyer = session('user');
        $role = session('role');

        // Pastikan login sebagai buyer
        if (!$buyer || $role !== 'buyer') {
            return redirect()->back()->with('error', 'You should login with buyer account!');
        }


        $seller = new Seller();
        $seller->username = $buyer->username;
        $seller->password = $buyer->password;
        $seller->no_telp  = $buyer->no_telp;
        $seller->save();




        Session::flush();

        
        return redirect('/login')->with('success', 'Your account has been upgraded to seller!');
    }


}
