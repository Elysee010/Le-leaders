<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PackController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/packs', [PackController::class, 'index']);
Route::get('/booking', [PackController::class, 'book']);
Route::get('/gallery', function () {
    return view('gallery');
});

Route::get('/support', function () {
    return view('support');
});

Route::get('/services/tourisme', [ServiceController::class, 'tourisme']);
Route::get('/services/residence', [ServiceController::class, 'residence']);
Route::get('/services/vehicle', [ServiceController::class, 'vehicle']);
