<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // --- Cek login ---
    if (!Session::has('user') || !Session::has('role')) {
        return redirect()->route('login')->with('error', 'Please log in first');
    }

    $role = session('role'); // 'admin' atau 'seller'
    $user = session('user');  // ambil objek user dari session
    $id_seller = $role === 'seller' ? $user->id : null;

    if ($role !== 'admin' && $role !== 'seller') {
        return redirect()->route('beranda.index')
            ->with('error', 'Only admins and sellers can use this!');
    }

    // --- Data global ---
    $adminCount = DB::table('admins')->count();
    $buyerCount = DB::table('buyers')->count();
    $sellerCount = DB::table('sellers')->count();
    $jenisCount = DB::table('jenis')->count();

    // --- Data dinamis per seller ---
    $produkCount = $transaksiCount = 0;

    if ($role === 'seller' && $id_seller) {
        $produkTable = "produk_{$id_seller}";

        $transaksiTable = "transaksi_{$id_seller}";

        if (\Schema::hasTable($produkTable)) {
            $produkCount = DB::table($produkTable)->count();
        }



        if (\Schema::hasTable($transaksiTable)) {
            $transaksiCount = DB::table($transaksiTable)->count();
        }
    }

    return view('dashboard', compact(
        'adminCount',
        'buyerCount',
        'sellerCount',
        'jenisCount',
        'produkCount',
        'transaksiCount'
    ));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
