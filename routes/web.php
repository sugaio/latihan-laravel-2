<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/produks',[ProdukController::class,'index'])->name('produk.index');
Route::get('/buat-produk',[ProdukController::class,'buat'])->name('produk.buat');
Route::post('/store-produk',[ProdukController::class,'store'])->name('produk.store');
Route::get('/show-produk/{id}',[ProdukController::class,'show'])->name('produk.show');
Route::get('/ubah-produk/{id}',[ProdukController::class,'edit'])->name('produk.ubah');

Route::put('/update-product/{id}',[ProdukController::class,'update'])->name('produk.update');

Route::delete('/destroy-product/{id}',[ProdukController::class,'destroy'])->name('produk.destroy');
Route::get('/show-trashed-product/{id}',[ProdukController::class,'showTrashed'])->name('trashed.show');

Route::get('/produk-terhapus',[ProdukController::class,'trashedProducts'])->name('produk.trashed');
Route::put('restore-product/{id}',[ProdukController::class,'restoreProduct'])->name('produk.restore');
Route::delete('delete-product/{id}',[ProdukController::class,'destroyProduct'])->name('produk.delete');
