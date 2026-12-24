<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CardApiController;
use App\Http\Controllers\Api\GuideController;

// Endpoint baca-saja untuk app Unity (header X-API-KEY)
Route::middleware(['card.key', 'throttle:60,1'])->group(function () {
    Route::get('/ping', fn () => ['ok' => true]);
    Route::get('/cards', [CardApiController::class, 'index']);
    Route::get('/guides', [GuideController::class, 'index']);
});
