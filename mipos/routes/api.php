<?php

use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\AuthenticationController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthenticationController::class, 'loginApi'])->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function (): void {
    Route::get('/me', [AuthenticationController::class, 'me']);
    Route::post('/logout', [AuthenticationController::class, 'logoutApi']);

    Route::prefix('productos')->name('api.productos.')->controller(ProductoController::class)->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{producto}', 'show')->whereNumber('producto')->name('show');
        Route::put('/{producto}', 'update')->whereNumber('producto')->name('update');
        Route::delete('/{producto}', 'destroy')->whereNumber('producto')->name('destroy');
        Route::post('/{id}/restaurar', 'restore')->whereNumber('id')->name('restore');
    });
});
