<?php

use App\Http\Controllers\EventoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Aquí defines las rutas de tu API. Estas rutas se cargan por el
| RouteServiceProvider dentro de un grupo que contiene el middleware "api".
|
*/
Route::apiResource('eventos', EventoController::class);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
