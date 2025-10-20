<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ChatbotConversationsController;
use App\Http\Controllers\ChatbotExternalApiController;
use App\Http\Controllers\ChatbotKnowledgeController;
use App\Http\Controllers\ChatbotSettingController;
use App\Http\Controllers\ChatbotTrialChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    Route::prefix('/chatbot')->name('chatbot.')->group(function () {
        Route::get('/', [ChatbotController::class, 'index'])->name('index');
        Route::post('/', [ChatbotController::class, 'store'])->name('store');
        Route::delete('/{id}', [ChatbotController::class, 'delete'])->name('delete');

        Route::prefix('/{id}')->name('detail.')->group(function () {
            Route::get('/instructions', [ChatbotController::class, 'show'])->name('show');
            Route::put('/instructions', [ChatbotController::class, 'update']);

            Route::get('/knowledge', [ChatbotKnowledgeController::class, 'index'])->name('knowledge');
            Route::prefix('/knowledge')->name('knowledge.')->group(function () {
                Route::get('/create', [ChatbotKnowledgeController::class, 'form'])->name('create');
                Route::get('/{key}/edit', [ChatbotKnowledgeController::class, 'form'])->name('edit');
                Route::post('/', [ChatbotKnowledgeController::class, 'store'])->name('store');
                Route::put('/{key}', [ChatbotKnowledgeController::class, 'update'])->name('update');
                Route::delete('/{key}', [ChatbotKnowledgeController::class, 'delete'])->name('delete');
            });

            Route::get('/external-api', [ChatbotExternalApiController::class, 'index'])->name('externalApi');
            Route::prefix('/external-api')->name('externalApi.')->group(function () {
                Route::get('/create', [ChatbotExternalApiController::class, 'form'])->name('create');
                Route::get('/{key}/edit', [ChatbotExternalApiController::class, 'form'])->name('edit');
                Route::post('/', [ChatbotExternalApiController::class, 'store'])->name('store');
                Route::put('/{apiId}', [ChatbotExternalApiController::class, 'update'])->name('update');
                Route::delete('/{apiId}', [ChatbotExternalApiController::class, 'delete'])->name('delete');
            });
            Route::get('/conversations', [ChatbotConversationsController::class, 'index'])->name('conversations');
            Route::prefix('/conversations')->name('conversations.')->group(function () {
                Route::get('/{key}/message', [ChatbotConversationsController::class, 'message'])->name('message');
            });
            Route::get('/settings', [ChatbotSettingController::class, 'index'])->name('settings');
            Route::prefix('/settings')->name('settings.')->group(function () {
                Route::put('/telegram', [ChatbotSettingController::class, 'telegram'])->name('telegram');
            });

            Route::get('/testing', [ChatbotTrialChatController::class, 'index'])->name('testing');
            Route::prefix('/testing')->name('testing.')->group(function () {
                Route::post('/create', [ChatbotTrialChatController::class, 'create'])->name('create');
            });
        });
    });

    Route::prefix('/media')->name('media.')->group(function () {
        Route::post('/upload', [MediaController::class, 'upload'])->name('upload');
        Route::get('/{id}/stream', [MediaController::class, 'stream'])->name('stream');
        Route::delete('/{id}', [MediaController::class, 'delete'])->name('delete');
    });

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
