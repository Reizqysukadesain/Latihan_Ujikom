<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StrukController;


Route::get('/', function () {
    return view('login');
});


route::get('/login', [LoginController::class, 'showLogin'])->name('login');
route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
route::get('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');


Route::resource('beranda', BerandaController::class);
Route::post('/upgrade-to-seller', [BerandaController::class, 'upgradeToSeller'])->name('upgrade.to.seller');

Route::resource('notif', TransaksiController::class);
Route::resource('struk', StrukController::class);
Route::resource('contact', ContactController::class);


Route::resource('dashboard', DashboardController::class);

Route::resource('admin', AdminController::class);
Route::resource('buyer', BuyerController::class);
Route::resource('seller', SellerController::class);
Route::get('/seller/produk', [ProdukController::class, 'index'])->name('seller.produk');

Route::resource('jenis', JenisController::class);
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::resource('produk', ProdukController::class);
Route::resource('transaksi', TransaksiController::class);


Route::resource('signup', SignupController::class);


