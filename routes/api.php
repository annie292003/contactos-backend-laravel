<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 1. Esto genera automáticamente los 5 endpoints base (/api/users)
Route::apiResource('users', UserController::class);

// 2. NUEVA RUTA: Para agregar una imagen extra a la galería de un contacto específico
Route::post('users/{id}/images', [UserController::class, 'addImage']);

// 3. NUEVA RUTA: Para eliminar una imagen específica de la galería usando su propio ID
Route::delete('images/{id}', [UserController::class, 'deleteImage']);