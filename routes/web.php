<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('gallery.index');
Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');
Route::get('/albums/{album}', [HomeController::class, 'show'])->middleware('auth')->name('albums.show');
Route::get('/photos/{foto}/image', [HomeController::class, 'image'])->name('photos.image');

Route::middleware('auth')->group(function () {
    Route::post('/photos', [HomeController::class, 'store'])->name('photos.store');
    Route::delete('/photos/{foto}', [HomeController::class, 'destroy'])->name('photos.destroy');
    Route::post('/photos/{foto}/comments', [HomeController::class, 'storeComment'])->name('photos.comments.store');
    Route::delete('/comments/{komentarFoto}', [HomeController::class, 'destroyComment'])->name('comments.destroy');
    Route::post('/photos/{foto}/likes', [HomeController::class, 'toggleLike'])->name('photos.likes.toggle');
});
