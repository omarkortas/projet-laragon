<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FilmController;

Route::get('/', [WelcomeController::class, 'index']);
Route::get('/sayhello/{nom?}', [WelcomeController::class, 'home']);

Route::get('form', [WelcomeController::class, 'create'])->name('form.create');
Route::post('form', [WelcomeController::class, 'store'])->name('form.store');

Route::get('contact', [ContactController::class, 'create']);
Route::post('contact', [ContactController::class, 'store']);

Route::get('confirm', function () {
    return view('confirm');
});

Route::get('/films/find', [FilmController::class, 'find'])->name('films.find');

Route::resource('films', FilmController::class);
Route::get('categorie/{nom}/films',
 [FilmController::class, 'index2'])->name('films.categorie');