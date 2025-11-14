<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jenis;
use App\Models\Seller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Cek login
        if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Please log in first');
        }

        // Cek role
        $role = session('role');
        if (!in_array($role, ['admin', 'seller'])) {
            return redirect()->route('beranda.index')->with('error', 'Only admins and sellers can use this!');
        }

        $id_seller = session('user')->id;

        // Cek tabel produk & jenis
        if (!Schema::hasTable("produk_{$id_seller}") || !Schema::hasTable("jenis")) {
            return redirect()->back()->with('error', 'Product or type table for this seller does not exist!');
        }

        // Join produk + jenis
        $produk = DB::table("produk_{$id_seller}")
            ->join("jenis", "produk_{$id_seller}.id_jenis", '=', "jenis.id")
            ->select("produk_{$id_seller}.*", "jenis.nama_jenis")
            ->get();

        return view('produk.index', compact('produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Session::has('user') || !in_array(session('role'), ['admin', 'seller'])) {
            return redirect()->route('beranda.index')->with('error', 'Only admins and sellers can use this!');
        }

        $seller = session('user');
        $jenis = Jenis::all();

        return view('produk.create', compact('jenis', 'seller'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!Session::has('user') || !in_array(session('role'), ['admin', 'seller'])) {
            return redirect()->route('beranda.index')->with('error', 'Only admins and sellers can use this!');
        }

        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'nama_produk' => 'required|max:50',
            'id_jenis' => 'required|integer',
            'harga' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'stok' => 'required|integer|min:0',
        ]);

        $harga = $validated['harga'];
        $diskon = $validated['diskon'] ?? 0;
        $harga_setelah_diskon = $harga - ($harga * $diskon / 100);

        // Upload gambar (opsional)
        $filename = 'nophoto.jpg';
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $filename = 'foto_' . uniqid() . '.' . $gambar->getClientOriginalExtension();
            $gambar->move(public_path('storage/images'), $filename);
        }

        $id_seller = session('user')->id;
        $username_seller = session('user')->username;

        // Pastikan tabel produk seller ada
        if (!Schema::hasTable("produk_{$id_seller}")) {
            return redirect()->back()->with('error', 'Product table not found for this seller!');
        }

        DB::table("produk_{$id_seller}")->insert([
            'gambar' => $filename,
            'nama_produk' => $validated['nama_produk'],
            'id_jenis' => $validated['id_jenis'],
            'harga' => $harga,
            'diskon' => $diskon,
            'harga_setelah_diskon' => $harga_setelah_diskon,
            'stok' => $validated['stok'],
            'ditambahkan_oleh' => $username_seller,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('produk.index')->with('success', 'Product added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (!Session::has('user') || !in_array(session('role'), ['admin', 'seller'])) {
            return redirect()->route('beranda.index')->with('error', 'Only admins and sellers can use this!');
        }

        $id_seller = session('user')->id;

        if (!Schema::hasTable("produk_{$id_seller}")) {
            return redirect()->route('produk.index')->with('error', 'Product table not found.');
        }

        $produk = DB::table("produk_{$id_seller}")->where('id', $id)->first();
        $jenis = Jenis::all();

        if (!$produk) {
            return redirect()->route('produk.index')->with('error', 'Product not found.');
        }

        

        return view('produk.edit', compact('produk', 'jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!Session::has('user') || !in_array(session('role'), ['admin', 'seller'])) {
            return redirect()->route('beranda.index')->with('error', 'Only admins and sellers can use this!');
        }

        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'nama_produk' => 'required|max:50',
            'id_jenis' => 'required|integer',
            'harga' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'stok' => 'required|integer|min:0',
        ]);

        $id_seller = session('user')->id;

        if (!Schema::hasTable("produk_{$id_seller}")) {
            return redirect()->route('produk.index')->with('error', 'Product table not found.');
        }

        $produk = DB::table("produk_{$id_seller}")->where('id', $id)->first();
        if (!$produk) {
            return redirect()->route('produk.index')->with('error', 'Product not found.');
        }

        $harga = $validated['harga'];
        $diskon = $validated['diskon'] ?? 0;
        $harga_setelah_diskon = $harga - ($harga * $diskon / 100);

        $filename = $produk->gambar;
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $filename = 'foto_' . uniqid() . '.' . $gambar->getClientOriginalExtension();
            $gambar->move(public_path('storage/images'), $filename);
        }

        DB::table("produk_{$id_seller}")
            ->where('id', $id)
            ->update([
                'gambar' => $filename,
                'nama_produk' => $validated['nama_produk'],
                'id_jenis' => $validated['id_jenis'],
                'harga' => $harga,
                'diskon' => $diskon,
                'harga_setelah_diskon' => $harga_setelah_diskon,
                'stok' => $validated['stok'],
                'updated_at' => now(),
            ]);

        return redirect()->route('produk.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!Session::has('user') || !in_array(session('role'), ['admin', 'seller'])) {
            return redirect()->route('beranda.index')->with('error', 'Only admins and sellers can use this!');
        }

        $id_seller = session('user')->id;

        if (!Schema::hasTable("produk_{$id_seller}")) {
            return redirect()->route('produk.index')->with('error', 'Product table not found.');
        }

        $produk = DB::table("produk_{$id_seller}")->where('id', $id)->first();
        if (!$produk) {
            return redirect()->route('produk.index')->with('error', 'Product not found.');
        }

        DB::table("produk_{$id_seller}")->where('id', $id)->delete();

        return redirect()->route('produk.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * Show products for homepage (beranda)
     */
    public function showBeranda()
    {
        $allProduk = collect();
        $sellers = Seller::all();

        foreach ($sellers as $seller) {
            $tabel = "produk_{$seller->id}";
            if (Schema::hasTable($tabel)) {
                $produkSeller = DB::table($tabel)->get();

                // Tambahkan info seller
                $produkSeller->transform(function ($item) use ($seller) {
                    $item->id_seller = $seller->id;
                    $item->ditambahkan_oleh = $seller->name ?? $seller->username;
                    return $item;
                });

                $allProduk = $allProduk->merge($produkSeller);
            }
        }

        $produk = $allProduk->sortByDesc('created_at');

        return view('beranda', compact('produk'));
    }
}
