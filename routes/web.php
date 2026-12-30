<?php
use App\Modules\Auth\Http\Controllers\LoginController;
use App\Modules\Auth\Http\Controllers\SecurityController;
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
    Route::get('/change-password', [SecurityController::class, 'show'])->name('password.change');
    Route::post('/change-password', [SecurityController::class, 'update']);
    Route::get('/account/security', [SecurityController::class, 'show'])->name('account.security');
    Route::post('/account/security', [SecurityController::class, 'update'])->name('account.security.update');
});
// Panel routes are loaded from routes/admin.php, routes/doctor.php and
// routes/customer.php by bootstrap/app.php (with auth + role middleware).
