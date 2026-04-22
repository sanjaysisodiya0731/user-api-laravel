<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum'); */

Route::controller(UserController::class)->group(function () {
    Route::get('/users', 'index');        // static route
    Route::post('/users', 'store');       // static route
    Route::delete('/users/{id}', 'destroy'); // dynamic
    Route::put('/users/{id}', 'update');     // dynamic
});
