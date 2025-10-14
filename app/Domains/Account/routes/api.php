<?php

use App\Domains\Account\Actions\AuthController;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Controllers\AccessTokenController;

//Route::post('/login', [AuthController::class, 'login'])->name('login');
//Route::post('/refresh', [AuthController::class, 'refresh'])->name('refresh');

// for except csrf-token
Route::post('/oauth/token', [AccessTokenController::class, 'issueToken']);
