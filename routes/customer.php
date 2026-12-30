<?php
use App\Http\Controllers\Customer\AppointmentController as CustomerAppointmentController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\HistoryController;
use App\Http\Controllers\Customer\PetController as CustomerPetController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
    Route::get('/dashboard', CustomerDashboardController::class)->name('dashboard');
    Route::resource('pets', CustomerPetController::class);
    Route::get('appointments/availability', [CustomerAppointmentController::class, 'availability'])->name('appointments.availability');
    Route::get('appointments', [CustomerAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/create', [CustomerAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('appointments', [CustomerAppointmentController::class, 'store'])->name('appointments.store');
    Route::get('appointments/{appointment}', [CustomerAppointmentController::class, 'show'])->name('appointments.show');
    Route::post('appointments/{appointment}/cancel', [CustomerAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::get('history', HistoryController::class)->name('history');
    Route::get('profile', [CustomerProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [CustomerProfileController::class, 'update'])->name('profile.update');
