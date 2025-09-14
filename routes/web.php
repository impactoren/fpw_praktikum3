<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\GameController;

// Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Buku
Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');

// Games
Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::post('/games', [GameController::class, 'store'])->name('games.store');

// Fun Facts
Route::get('/funfacts', function () {
    return view('funfacts');
})->name('funfacts');

// Contact
Route::get('/contact', function () {
    return view('contact');
})->name('contact');


