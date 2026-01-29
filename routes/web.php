<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Home route (redirect)
Route::get('/', function () {
    return redirect('/registration');
});

// Registration routes
Route::get('/registration', [AuthController::class, 'register']);
Route::post('/registration', [AuthController::class, 'registerSubmit']);

// Other pages
Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'loginSubmit']);
Route::get('/about', [AuthController::class, 'about']);