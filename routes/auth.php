<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// AUTH

Route::get('/creer-mon-compte', [AuthController::class, 'showRegister'])
    ->name('register');
Route::post('/creer-mon-compte', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login');

Route::get('/deconnexion', [AuthController::class, 'logout'])
    ->name('logout');