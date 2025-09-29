<?php

use App\Http\Controllers\FollowerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeopleController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/getPeoples', [PeopleController::class,'__invoke'])->name('getPeople');

    Route::post('/follow', [FollowerController::class, '__invoke']);

    Route::get('/profile', [ProfileController::class, 'index']);

});

require __DIR__.'/auth.php';
