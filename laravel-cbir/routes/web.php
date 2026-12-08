<?php

use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

// Halaman utama diarahkan ke daftar gambar
Route::get('/', function () {
    return redirect()->route('images.index');
});

// Route khusus harus ditulis sebelum Route::resource
Route::get('/images/search', [ImageController::class, 'searchForm'])
    ->name('images.search.form');

Route::post('/images/search', [ImageController::class, 'search'])
    ->name('images.search');

Route::post('/images/reindex', [ImageController::class, 'reindex'])
    ->name('images.reindex');

// Membuat route CRUD untuk gambar
Route::resource('images', ImageController::class);