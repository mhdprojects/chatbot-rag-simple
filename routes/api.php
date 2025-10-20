<?php

use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\WebhookTelegramController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductApiController::class, 'index']);

Route::prefix('/reservations')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\ReservationApiController::class, 'index']);
    Route::post('/', [\App\Http\Controllers\Api\ReservationApiController::class, 'store']);
});

Route::post('/webhook/telegram/{chatbotId}', [WebhookTelegramController::class, 'handle'])->name('webhook.telegram');
