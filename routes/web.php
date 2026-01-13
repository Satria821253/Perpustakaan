<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;


Route::get('/Home', [HomeController::class, 'showBerandaFrom'])->name('Beranda');

Route::get('/', function () {
    return view('Home.Beranda');
});

Route::resource('kategori', KategoriController::class);
Route::resource('penerbit', PenerbitController::class);
Route::resource('buku', BukuController::class);
