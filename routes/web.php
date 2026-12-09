<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\Admin\TripController as AdminTripController;
use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\AccommodationController as AdminAccommodationController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\TransportController as AdminTransportController;
use App\Http\Controllers\UserTripController;
use App\Http\Controllers\UserDestinationController;
use App\Http\Controllers\UserActivityController;
use App\Http\Controllers\UserAccommodationController;
use App\Http\Controllers\UserTransportController;
use App\Http\Controllers\PasswordResetCodeController;

// Routes publiques
Route::get('/', [HomeController::class, 'index']);
Route::get('/contact', [ContactController::class, 'index']);
Route::get('/trips', [TripController::class, 'index']);
Route::get('/trips/{id}', [TripController::class, 'show'])->name('trips.show');
Route::post('/contact', [ContactController::class, 'store']);
Route::get('/forgot-password-code', [PasswordResetCodeController::class, 'showEmailForm'])->name('password.code.request');
Route::post('/forgot-password-code', [PasswordResetCodeController::class, 'sendCode'])->name('password.code.send');
Route::get('/verify-code', [PasswordResetCodeController::class, 'showVerifyForm'])->name('password.code.verify');
Route::post('/verify-code', [PasswordResetCodeController::class, 'verifyCode'])->name('password.code.check');
Route::get('/reset-password-code', [PasswordResetCodeController::class, 'showResetForm'])->name('password.code.reset');
Route::post('/reset-password-code', [PasswordResetCodeController::class, 'resetPassword'])->name('password.code.update');

// Routes protégées (auth requis)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/my-trips/generate', [UserTripController::class, 'generate'])->name('my-trips.generate');
    Route::resource('/my-trips', UserTripController::class);
    // Destinations
    Route::get('/my-trips/{trip}/destinations/create', [UserDestinationController::class, 'create']);
    Route::post('/my-trips/{trip}/destinations', [UserDestinationController::class, 'store']);
    Route::delete('/my-trips/{trip}/destinations/{destination}', [UserDestinationController::class, 'destroy']);

    // Activités
    Route::get('/my-trips/{trip}/destinations/{destination}/activities/create', [UserActivityController::class, 'create']);
    Route::post('/my-trips/{trip}/destinations/{destination}/activities', [UserActivityController::class, 'store']);
    Route::delete('/my-trips/{trip}/destinations/{destination}/activities/{activity}', [UserActivityController::class, 'destroy']);

    // Hébergements
    Route::get('/my-trips/{trip}/destinations/{destination}/accommodations/create', [UserAccommodationController::class, 'create']);
    Route::post('/my-trips/{trip}/destinations/{destination}/accommodations', [UserAccommodationController::class, 'store']);
    Route::delete('/my-trips/{trip}/destinations/{destination}/accommodations/{accommodation}', [UserAccommodationController::class, 'destroy']);

    // Transports
    Route::get('/my-trips/{trip}/transports/create', [UserTransportController::class, 'create']);
    Route::post('/my-trips/{trip}/transports', [UserTransportController::class, 'store']);
    Route::delete('/my-trips/{trip}/transports/{transport}', [UserTransportController::class, 'destroy']);
});

// Routes admin uniquement
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::post('/admin/trips/generate', [AdminTripController::class, 'generate'])->name('trips.generate');
    Route::resource('/admin/trips', AdminTripController::class);
    Route::resource('/admin/activities', AdminActivityController::class);
    Route::resource('/admin/accommodations', AdminAccommodationController::class);
    Route::resource('/admin/destinations', AdminDestinationController::class);
    Route::resource('/admin/transports', AdminTransportController::class);
});

require __DIR__.'/auth.php';