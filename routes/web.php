
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PackController;

// Route pour la page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');
// Redirection de /home vers /
Route::get('/home', function () {
    return redirect()->route('home');
});

// Routes pour les services
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/tourisme', [ServiceController::class, 'tourisme'])->name('services.tourisme');
Route::get('/services/residence', [ServiceController::class, 'residence'])->name('services.residence');
Route::get('/services/vehicle', [ServiceController::class, 'vehicle'])->name('services.vehicle');

// Routes pour les packs et réservation
Route::get('/packs', [PackController::class, 'index'])->name('packs');
Route::get('/booking', [PackController::class, 'book'])->name('booking');

// Route pour la galerie
Route::get('/gallery', function () {
    return view('gallery');
})->name('gallery');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Route pour le support
Route::get('/support', function () {
    return view('support');
})->name('support');

// Routes pour le paiement
Route::get('/payment-form', [PaymentController::class, 'showPaymentForm'])->name('payment.form');
Route::post('/payment-process', [PaymentController::class, 'processPayment'])->name('payment.process');
Route::get('/payment-paypal', [PaymentController::class, 'showPaypalForm'])->name('payment.paypal');
Route::get('/payment-visa', [PaymentController::class, 'showVisaForm'])->name('payment.visa');
Route::post('/payment-process', [PaymentController::class, 'processPayment'])->name('payment.process');

