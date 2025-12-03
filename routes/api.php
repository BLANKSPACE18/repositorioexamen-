<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CancionController;
use App\Http\Controllers\CantanteController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('cancion')->group(function () {
    Route::get('/', [CancionController::class, 'readall']);
    Route::post('/', [CancionController::class, 'create']);
    Route::get('/{id}', [CancionController::class, 'showone']);
    Route::put('/{id}', [CancionController::class, 'update']);
    Route::delete('/{id}', [CancionController::class, 'delete']);
});

Route::prefix('cantante')->group(function () {
    Route::get('/', [CantanteController::class, 'readall']);
    Route::post('/', [CantanteController::class, 'create']);
    Route::get('/{id}', [CantanteController::class, 'showone']);
    Route::put('/{id}', [CantanteController::class, 'update']);
    Route::delete('/{id}', [CantanteController::class, 'delete']);
});