<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardCollectionController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\Admin\CardController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuideController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Situs Publik: Beranda, Card Collection, Tentang
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/card-collection', [CardCollectionController::class, 'index'])
    ->name('card.collection');

Route::get('/tentang', fn () => view('about'))->name('about');

// Detail kartu karakter (dibuka dari Beranda)
Route::get('/karakter/{card}', [CharacterController::class, 'show'])
    ->whereNumber('card')
    ->name('characters.show');

/*
|--------------------------------------------------------------------------
| Autentikasi (khusus admin)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/proses-login', [AuthController::class, 'prosesLogin'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Panel Admin: Dashboard, Kelola Karakter, Kelola Guides, Pengguna & Hak Akses
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('karakter', CardController::class)
            ->parameters(['karakter' => 'karakter'])
            ->except(['create', 'show', 'edit']);

        Route::resource('guides', GuideController::class)
            ->except(['create', 'show', 'edit']);

        Route::get('/pengguna', [UserController::class, 'index'])->name('users');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
