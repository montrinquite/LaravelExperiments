<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/login', [TestController::class, 'login'])
    ->name('login');

Route::get('/about', [TestController::class, 'about'])
    ->name('about');

Route::get('/contact', [TestController::class, 'contact'])
    ->name('contact');

Route::get('/', [TestController::class, 'home'])
    ->name('home');