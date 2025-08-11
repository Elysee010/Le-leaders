<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/tourisme', [ServiceController::class, 'tourisme']);
Route::get('/services/residence', [ServiceController::class, 'residence']);
Route::get('/services/vehicle', [ServiceController::class, 'vehicle']);
