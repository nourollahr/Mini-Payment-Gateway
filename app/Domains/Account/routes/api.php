<?php

use App\Domains\Account\Actions\AuthController;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Laravel\Passport\Http\Controllers\AuthorizationController;

// Route::post('/login', [AuthController::class, 'login'])->name('login');
// Route::post('/refresh', [AuthController::class, 'refresh'])->name('refresh');

Route::middleware('auth')->group(function () {
//    Route::get('/auth/ticktick', [AuthController::class, 'redirectTo'])->name('auth.ticktick');
    Route::post('/auth/ticktick/callback', [AuthController::class, 'handleCallback'])->name('ticktick.callback');
});

// for except csrf-token
//Route::post('/oauth/token', [AccessTokenController::class, 'issueToken']);
//Route::get('/oauth/authorize', [AuthorizationController::class, 'authorize']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/me', [AuthController::class, 'me']);

//Route::get('/oauth/authorize', [AuthorizationController::class, 'authorize'])->middleware(['auth', 'web']);
