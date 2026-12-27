<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CardApiController;
use App\Http\Controllers\Api\GuideController;

Route::middleware(['card.key', 'throttle:60,1'])->group(function () {

    // Cek koneksi
    Route::get('/ping', fn() => ['ok' => true]);
    // Semua kartu
    Route::get('/cards', [CardApiController::class, 'index']);
    // Detail kartu
    Route::get('/cards/{id}', [CardApiController::class, 'show'])->whereNumber('id');
    // Update kartu
    Route::put('/cards/{id}', [CardApiController::class, 'update'])->whereNumber('id');
    // Delete kartu
    Route::delete('/cards/{id}', [CardApiController::class, 'destroy'])->whereNumber('id');
    // Character Card
    Route::get('/characters', [CardApiController::class, 'characters']);
    // Action Card
    Route::get('/action-cards', [CardApiController::class, 'actionCards']);
    // Mission Card
    Route::get('/mission-cards', [CardApiController::class, 'missionCards']);
    // Item Card
    Route::get('/item-cards', [CardApiController::class, 'itemCards']);
    // Guide
    Route::get('/guides', [GuideController::class, 'index']);
});
