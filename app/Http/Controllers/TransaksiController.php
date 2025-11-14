<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource for the logged-in seller.
     */
    public function index()
{
   $role = session('role'); // ambil role dari session
if ($role !== 'admin' && $role !== 'seller') {
    return redirect()->route('beranda.index')
        ->with('error', 'Only admins and sellers can use this!');
}


    $sellerId = session('user')->id;
    $transaksiTable = "transaksi_{$sellerId}";
    $produkTable = "produk_{$sellerId}"; // tabel produk dinamis per seller

    // Pastikan tabel transaksi ada
    if (!DB::getSchemaBuilder()->hasTable($transaksiTable)) {
        DB::statement("CREATE TABLE IF NOT EXISTS {$transaksiTable} (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            id_transaksi VARCHAR(50) NOT NULL UNIQUE,
            id_produk INT NOT NULL,
            id_buyer INT NOT NULL,
            nama_buyer VARCHAR(255) NOT NULL,
            alamat VARCHAR(500) NOT NULL,
            jumlah INT NOT NULL,
            total DECIMAL(15,2) NOT NULL,
            id_seller INT NOT NULL,
            id_admin INT NULL,
            tanggal DATE NOT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )");
    }

    // Pastikan tabel produk seller ada (opsional)
    if (!DB::getSchemaBuilder()->hasTable($produkTable)) {
        DB::statement("CREATE TABLE IF NOT EXISTS {$produkTable} (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nama_produk VARCHAR(255) NOT NULL,
            harga DECIMAL(15,2) NOT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )");
    }

    // Ambil transaksi + nama produk + username seller
    $transaksi = DB::table("{$transaksiTable} as t")
        ->leftJoin("{$produkTable} as p", 't.id_produk', '=', 'p.id')
        ->leftJoin('sellers as u', 't.id_seller', '=', 'u.id')
        ->leftJoin('buyers as b', 't.id_buyer', '=', 'b.id')
        ->select('t.*', 'p.nama_produk', 'u.username as seller_username', 'b.username as nama_akun_buyer')
        ->get();

    return view('transaksi.index', compact('transaksi'));
}


    /**
     * Show form for buyer to create a transaction.
     */
    public function create(Request $request)
    {
 if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Please log in first');
        }

        $sellerId = $request->query('seller');
        $produkId = $request->query('produk');
        $sellerName = $request->query('sellerName');

        if (!$sellerId || !$produkId) {
            return redirect()->back()->with('error', 'Data produk atau seller tidak ditemukan!');
        }

        $selectedProduk = DB::table("produk_{$sellerId}")->where('id', $produkId)->first();

        if (!$selectedProduk) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan!');
        }

        return view('transaksi.create', compact('selectedProduk', 'sellerId', 'sellerName'));
    }

    /**
     * Store a newly created transaction in seller's dynamic table.
     */
    public function store(Request $request)
{
    $request->validate([
        'id_produk' => 'required|integer',
        'nama_buyer' => 'required|string|max:255',
        'alamat' => 'required|string|max:500',
        'jumlah' => 'required|integer|min:1',
        'total' => 'required|numeric',
        'id_seller' => 'required'
    ]);

    $buyerId = session('user')->id;
    $sellerId = $request->id_seller;
    $tableName = "transaksi_{$sellerId}";
    $produkTable = "produk_{$sellerId}";

    // Cek apakah produk ada
    $produk = DB::table($produkTable)->where('id', $request->id_produk)->first();
    if (!$produk) {
        return redirect()->back()->with('error', 'Product not found!');
    }

    // Cek stok
    if ($request->jumlah > $produk->stok) {
        return redirect()->back()->with('error', 'Product stock is not enough or is out of! Stock : ' . $produk->stok);
    }

    // Pastikan tabel transaksi ada
    if (!DB::getSchemaBuilder()->hasTable($tableName)) {
        DB::statement("CREATE TABLE IF NOT EXISTS {$tableName} (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            id_transaksi VARCHAR(50) NOT NULL UNIQUE,
            id_produk INT NOT NULL,
            id_buyer INT NOT NULL,
            nama_buyer VARCHAR(255) NOT NULL,
            alamat VARCHAR(500) NOT NULL,
            jumlah INT NOT NULL,
            total DECIMAL(15,2) NOT NULL,
            id_seller INT NOT NULL,
            id_admin INT NULL,
            tanggal DATE NOT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )");
    }

    // Generate unique id_transaksi
    do {
        $id_transaksi = 'TRX' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    } while (DB::table($tableName)->where('id_transaksi', $id_transaksi)->exists());

    // Insert transaksi
    DB::table($tableName)->insert([
        'id_transaksi' => $id_transaksi,
        'id_produk' => $request->id_produk,
        'id_buyer' => $buyerId,
        'nama_akun_buyer' => $buyerId,
        'nama_buyer' => $request->nama_buyer,
        'alamat' => $request->alamat,
        'jumlah' => $request->jumlah,
        'total' => $request->total,
        'id_seller' => $sellerId,
        'id_admin' => 1, // default admin
        'tanggal' => Carbon::now()->toDateString(),
        'created_at' => now(),
        'updated_at' => now()
    ]);

    // Kurangi stok produk
    DB::table($produkTable)
        ->where('id', $request->id_produk)
        ->decrement('stok', $request->jumlah);

        // Buat array data transaksi yang baru dibuat
// Ambil nama produk dari tabel produk seller
$namaProduk = $produk->nama_produk ?? '';

// Ambil username seller dari tabel sellers



// Buat array data transaksi yang baru dibuat
$transaksiBaru = [
    'id_transaksi' => $id_transaksi,
    'id_produk' => $request->id_produk,
    'nama_produk' => $produk->nama_produk ?? '',
    'id_buyer' => $buyerId,
    'nama_buyer' => $request->nama_buyer,
    'alamat' => $request->alamat,
    'jumlah' => $request->jumlah,
    'total' => $request->total,
    'id_seller' => $sellerId,
    'tanggal' => Carbon::now()->toDateString(),
];


// Redirect ke halaman struk dengan data transaksi
return redirect()->route('struk.index')->with('transaksi', (object) $transaksiBaru);


}


    /**
     * Show form to edit a transaction (seller only).
     */
    public function edit($id)
{
    if (!Session::has('user') || session('role') !== 'seller') {
        return redirect()->route('beranda.index')->with('error', 'Only sellers can edit transactions!');
    }

    $sellerId = session('user')->id;
    $tableName = "transaksi_{$sellerId}";

    $transaksi = DB::table($tableName)->where('id_transaksi', $id)->first();
    if (!$transaksi) {
        return redirect()->route('transaksi.index')->with('error', 'Transaction not found!');
    }

    $produk = DB::table("produk_{$sellerId}")->get();
    $sellerName = session('user')->username; // langsung ambil dari session

    $buyer = DB::table('buyers')->where('id', $transaksi->id_buyer)->first();
    $nama_akun_buyer = $buyer ? $buyer->username : '';

    $produk = DB::table("produk_{$sellerId}")->get();



    return view('transaksi.edit', compact('transaksi', 'produk', 'sellerName', 'nama_akun_buyer'));
}

    /**
     * Update a transaction (seller only).
     */
    public function update(Request $request, $id)
{
    if (!Session::has('user') || session('role') !== 'seller') {
        return redirect()->route('beranda.index')->with('error', 'Only sellers can update transactions!');
    }

    $request->validate([
        'id_produk' => 'required|integer',
        'nama_buyer' => 'required|string|max:255',
        'alamat' => 'required|string|max:500',
        'jumlah' => 'required|integer|min:1',
        'total' => 'required|numeric',
    ]);

    $sellerId = session('user')->id;
    $tableName = "transaksi_{$sellerId}";

    DB::table($tableName)->where('id_transaksi', $id)->update([
        'id_produk' => $request->id_produk,
        'nama_buyer' => $request->nama_buyer,
        'alamat' => $request->alamat,
        'jumlah' => $request->jumlah,
        'total' => $request->total,
        'updated_at' => now()
    ]);

    return redirect()->route('transaksi.index')->with('success', 'Transaction has been updated!');
}


    /**
     * Delete a transaction (seller only).
     */
    public function destroy($id)
    {
        if (!Session::has('user') || session('role') !== 'seller') {
            return redirect()->route('beranda.index')->with('error', 'Only sellers can delete transactions!');
        }

        $sellerId = session('user')->id;
        $tableName = "transaksi_{$sellerId}";

        DB::table($tableName)->where('id', $id)->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transactin has been deleted!');
    }
}
