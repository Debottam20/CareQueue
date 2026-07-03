<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/home', [HomeController::class, 'index'])->middleware(['auth', 'verified'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Patient routes
    Route::prefix('patient')->name('patient.')->group(function () {
        Route::get('/calendar', [AppointmentController::class, 'calendar'])->name('calendar');
        Route::get('/appointments', [AppointmentController::class, 'myAppointments'])->name('appointments');
        Route::get('/available-doctors', [AppointmentController::class, 'getAvailableDoctors'])->name('available-doctors');
        Route::post('/book-appointment', [AppointmentController::class, 'book'])->name('book-appointment');
        Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('cancel-appointment');
    });

    // Admin routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
        Route::resource('doctors', DoctorController::class);
        Route::resource('patients', PatientController::class)->except(['create', 'store']);
    });
});

require __DIR__.'/auth.php';
