<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home']);
Route::get('/about', [SiteController::class, 'about']);
Route::get('/events', [SiteController::class, 'events']);
Route::get('/events/{id}', [SiteController::class, 'show'])->whereNumber('id');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth', ['title' => 'Вход'])->name('login');
    Route::view('/register', 'auth', ['title' => 'Регистрация']);
    Route::post('/login', [AccountController::class, 'login']);
    Route::post('/register', [AccountController::class, 'register']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AccountController::class, 'logout']);
    Route::get('/profile', [AccountController::class, 'profile']);
    Route::post('/profile', [AccountController::class, 'update']);
    Route::view('/profile/password', 'auth', ['title' => 'Смена пароля']);
    Route::post('/profile/password', [AccountController::class, 'password']);
    Route::redirect('/teams', '/profile');
});
use App\Http\Controllers\ApplicationController;

Route::view('/volunteer', 'volunteer');
Route::view('/volunteer/thanks', 'thanks');
Route::post('/volunteer', [ApplicationController::class, 'store'])->middleware('guest');
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/applications', [ApplicationController::class, 'index']);
    Route::post('/applications/{id}', [ApplicationController::class, 'review'])->whereNumber('id');
});
