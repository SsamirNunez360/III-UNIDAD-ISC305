<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticationController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthenticationController::class, 'loginWeb'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function (): void {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [AuthenticationController::class, 'logoutWeb'])->name('logout');

    Route::prefix('productos')->name('productos.')->controller(ProductoController::class)->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/crear', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{producto}', 'show')->whereNumber('producto')->name('show');
        Route::get('/{producto}/editar', 'edit')->whereNumber('producto')->name('edit');
        Route::put('/{producto}', 'update')->whereNumber('producto')->name('update');
        Route::delete('/{producto}', 'destroy')->whereNumber('producto')->name('destroy');
        Route::post('/{id}/restaurar', 'restore')->whereNumber('id')->name('restore');
    });
});
