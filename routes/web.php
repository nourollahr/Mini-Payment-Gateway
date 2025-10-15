<?php

// routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Controllers\AuthorizationController;


//Route::middleware(['web', 'auth'])->group(function () {
//    Route::get('/oauth/authorize', [AuthorizationController::class, 'authorize']);
//    Route::post('/oauth/authorize', [AuthorizationController::class, 'approve']);
//    Route::delete('/oauth/authorize', [AuthorizationController::class, 'deny']);
//});

Route::get('/welcome', function (Request $request) {
    $name = $request->query('name');
    return view('welcome', compact('name'));
});
