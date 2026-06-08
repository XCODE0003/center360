<?php

use App\Http\Controllers\ProgramPageController;
use Illuminate\Support\Facades\Route;

// Публичные страницы
Route::inertia('/', 'Home')->name('home');
Route::inertia('/investors', 'Investors')->name('investors');
Route::inertia('/experts', 'Experts')->name('experts');
Route::get('/programs', [ProgramPageController::class, 'index'])->name('programs');
Route::inertia('/about', 'About')->name('about');
Route::inertia('/partnerships', 'Partnerships')->name('partnerships');
Route::inertia('/contact', 'Contact')->name('contact');
Route::inertia('/about-me', 'AboutMe')->name('about-me');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
