<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Bisa dibuka tanpa login
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/katalog', [PageController::class, 'catalog'])->name('catalog');
Route::get('/game/{game}', [PageController::class, 'show'])->name('game.show');
Route::get('/game/{game}/buka/{platform}', [PageController::class, 'open'])->name('game.open');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Khusus admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [GameController::class, 'index'])->name('dashboard');
    Route::resource('games', GameController::class)->except(['index', 'show']);
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/laporan', [GameController::class, 'report'])->name('report');
});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});