<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::post('/dashboard', [DashboardController::class, 'storePost'])
    ->name('dashboard');

Route::delete('/post/{post}', [DashboardController::class, 'destroy'])
    ->name('delete-post');

require __DIR__.'/auth.php';
