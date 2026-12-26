<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::resource('recipes', RecipeController::class)->only(['index', 'show']);

Route::view('/tips', 'tips')->name('tips');
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});