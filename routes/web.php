<?php

use App\Http\Controllers\checkoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\admin\pembelianController;
use Illuminate\Support\Facades\Route;

Route::get('/admin', function () {
    return view('welcome');
});

Route::get('/', function () {
    $barang = DB::table('tbbarang')->get();

    return view('fruitaa.content.home', compact('barang'));
});


// admin
Route::resource('produk', 'App\Http\Controllers\admin\produkController');
Route::resource('kategori', 'App\Http\Controllers\admin\kategoriController');
Route::resource('satuan', 'App\Http\Controllers\admin\satuanController');
Route::resource('penjualan', 'App\Http\Controllers\admin\penjualanController');
Route::get('/detailjual{nobukti}', 'App\Http\Controllers\admin\penjualanController@detailpenjualan');
Route::resource('pemasok', 'App\Http\Controllers\admin\pemasokController');
Route::post('update/{nobukti}', 'App\Http\Controllers\admin\penjualanController@verifikasi');
Route::post('reject/{nobukti}', 'App\Http\Controllers\admin\penjualanController@tolak');
Route::resource('pembelian', 'App\Http\Controllers\admin\pembelianController');
Route::get('deletebeli/{id}','App\Http\Controllers\admin\pembelianController@deletebeli');
Route::get('/beli/detail/{nobukti}', 'App\Http\Controllers\admin\pembelianController@detailbeli')->name('detail.beli');
Route::get('/resetnobukti',[pembelianController::class,'resetnobukti']);
Route::resource('profileadmin', 'App\Http\Controllers\profileadminController');

// ecommerce
Route::get('detail/{id}', [CustomerController::class, 'detail'])->name('detail');
Route::post('addtocart/{id}', [CustomerController::class, 'addtocart'])->name('addtocart')->middleware('auth');
Route::get('about', [CustomerController::class, 'about'])->name('about');
Route::get('shop', [CustomerController::class, 'shop'])->name('shop');
Route::get('cart', [CustomerController::class, 'cart'])->name('cart')->middleware('auth');
Route::get('cart/{id}', [CustomerController::class, 'deleteCart'])->name('cart.delete')->middleware('auth');
Route::get('checkout', [checkoutController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::post('/prosescheckout', [CheckoutController::class, 'prosescheckout'])->middleware('auth');
Route::get('contact', [CustomerController::class, 'contact'])->name('contact');
Route::get('thanks', [CustomerController::class, 'thanks'])->name('thanks');
require __DIR__ . '/auth.php';
