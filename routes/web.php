<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('/', function () {
    return view('landing.index');
});

// halaman login
Route::view('/login', 'auth.login')->name('login');

// halaman register
Route::get('/register', [RegisteredUserController::class, 'create'])
    ->name('register');

// proses register
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->name('register.store');
