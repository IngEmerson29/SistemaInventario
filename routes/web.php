<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\ProductoController;
use \App\Http\Controllers\CategoriaController;
use \App\Http\Controllers\UserController;   
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {

    return view('login');
})->name('login.form');

Route::post('/', [AuthController::class, 'login'])->name('login');


Route::middleware(['auth'])->group(function(){

    Route::resource('productos', ProductoController::class);
    
    Route::resource('categorias', CategoriaController::class);

    Route::resource('usuarios', UserController::class);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');