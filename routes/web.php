<?php
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\MedicalRecordController as AdminMedicalRecordController;
use App\Http\Controllers\Admin\PetController as AdminPetController;
use App\Http\Controllers\Admin\PetTypeController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Customer\AppointmentController as CustomerAppointmentController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\HistoryController;
use App\Http\Controllers\Customer\PetController as CustomerPetController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Doctor\AppointmentController as DoctorAppointmentController;
use App\Http\Controllers\Doctor\CalendarController;
use App\Http\Controllers\Doctor\CustomerController as DoctorCustomerController;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\MedicalRecordController as DoctorMedicalRecordController;
use App\Http\Controllers\Doctor\ProfileController as DoctorProfileController;
use App\Modules\Core\Http\Controllers\NotificationController;
use App\Modules\Core\Http\Controllers\PrivateFileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect(auth()->user()->dashboardPath()) : redirect('/login');
});
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/files', [PrivateFileController::class, 'store'])->name('files.store');
    Route::get('/files/{uploadedFile}/download', [PrivateFileController::class, 'download'])->name('files.download');
    Route::get('/change-password', [ChangePasswordController::class, 'show'])->name('password.change');
    Route::post('/change-password', [ChangePasswordController::class, 'update']);
});

// ---------- Admin ----------
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::resource('customers', AdminCustomerController::class)->except(['show'])->parameters(['customers' => 'customer']);
    Route::get('customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
    Route::resource('pets', AdminPetController::class);
    Route::resource('doctors', AdminDoctorController::class);
    Route::get('pet-types', [PetTypeController::class, 'index'])->name('pet-types.index');
    Route::post('pet-types', [PetTypeController::class, 'store'])->name('pet-types.store');
    Route::put('pet-types/{petType}', [PetTypeController::class, 'update'])->name('pet-types.update');
    Route::get('appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/create', [AdminAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('appointments', [AdminAppointmentController::class, 'store'])->name('appointments.store');
    Route::get('appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
    Route::get('appointments/{appointment}/edit', [AdminAppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('appointments/{appointment}', [AdminAppointmentController::class, 'update'])->name('appointments.update');
    Route::get('medical-records', [AdminMedicalRecordController::class, 'index'])->name('medical.index');
    Route::get('medical-records/{medicalRecord}', [AdminMedicalRecordController::class, 'show'])->name('medical.show');
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

// ---------- Doctor ----------
Route::middleware(['auth','role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', DoctorDashboardController::class)->name('dashboard');
    Route::get('calendar', CalendarController::class)->name('calendar');
    Route::get('appointments', [DoctorAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/{appointment}', [DoctorAppointmentController::class, 'show'])->name('appointments.show');
    Route::put('appointments/{appointment}', [DoctorAppointmentController::class, 'update'])->name('appointments.update');
    Route::get('customers', [DoctorCustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{customer}', [DoctorCustomerController::class, 'show'])->name('customers.show');
    Route::get('pets/{pet}', [DoctorCustomerController::class, 'showPet'])->name('pets.show');
    Route::get('medical-records', [DoctorMedicalRecordController::class, 'index'])->name('medical.index');
    Route::get('medical-records/create', [DoctorMedicalRecordController::class, 'create'])->name('medical.create');
    Route::post('medical-records', [DoctorMedicalRecordController::class, 'store'])->name('medical.store');
    Route::get('medical-records/{medicalRecord}', [DoctorMedicalRecordController::class, 'show'])->name('medical.show');
    Route::get('profile', [DoctorProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [DoctorProfileController::class, 'update'])->name('profile.update');
});

// ---------- Customer ----------
Route::middleware(['auth','role:customer'])->prefix('customer')->name('customer.')->group(function () {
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
});
