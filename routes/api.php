<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FilmController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| Routes publiques (auth)
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Routes publiques (films GET)
|--------------------------------------------------------------------------
*/

Route::get('films', [FilmController::class, 'index']);
Route::get('films/{id}', [FilmController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Routes protégées (JWT)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->group(function () {

    // auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // USER + ADMIN
    Route::post('films', [FilmController::class, 'store']);

    // ADMIN uniquement
    Route::put('films/{id}', [FilmController::class, 'update'])
        ->middleware('role:ADMIN');

    Route::delete('films/{id}', [FilmController::class, 'destroy'])
        ->middleware('role:ADMIN');

});