<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\GenreController;

Route::redirect('/', '/performances');

Route::resource('performances', PerformanceController::class);

Route::resource('genres', GenreController::class)
    ->only(['index', 'show']);