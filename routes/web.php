<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;


// essas rotas so estarão disponiveis se quando o usuario não esta autenticado
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::get('/login_user/{id}', [AuthController::class, 'login_user'])->name('login_user');
});

// ja essa são as rotas que so poderam ser executadas se o usuario estiver autenticado
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/home');
    Route::get('/home', [MainController::class, 'index'])->name('home');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/post_create', [MainController::class, 'create'])->name('post_create');

    // ja que essas rotas so poderam ser acessiveis ah quem esta autenticado, então ela fica dentro de middleware
    Route::get('/post_update/{id}', [MainController::class, 'update'])->name('post_update');
    Route::get('/post_delete/{id}', [MainController::class, 'delete'])->name('post_delete');
});
