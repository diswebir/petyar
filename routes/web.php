<?php

declare(strict_types=1);

use App\Core\Router;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CustomerAppointmentController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPanelController;
use App\Http\Controllers\CustomerPetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorAppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorPanelController;
use App\Http\Controllers\DoctorPatientController;
use App\Http\Controllers\DoctorScheduleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\PetDocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;

return static function (Router $router): void {
    // ------------------------------------------------------------------
    // Public / authentication
    // ------------------------------------------------------------------
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
    $router->post('/login', [AuthController::class, 'login'], ['guest']);
    $router->post('/logout', [AuthController::class, 'logout'], ['auth']);

    // ------------------------------------------------------------------
    // Web installer (available only before installation)
    // ------------------------------------------------------------------
    $router->get('/install', [InstallerController::class, 'index']);
    $router->post('/install/requirements', [InstallerController::class, 'postRequirements']);
    $router->post('/install/database', [InstallerController::class, 'postDatabase']);
    $router->post('/install/admin', [InstallerController::class, 'postAdmin']);
    $router->post('/install/finish', [InstallerController::class, 'postFinish']);

    // ------------------------------------------------------------------
    // Shared authenticated pages
    // ------------------------------------------------------------------
    $router->get('/notifications', [NotificationController::class, 'index'], ['auth']);
    $router->post('/notifications/read-all', [NotificationController::class, 'readAll'], ['auth']);
    $router->post('/notifications/{id}/read', [NotificationController::class, 'read'], ['auth']);
    $router->get('/profile', [ProfileController::class, 'edit'], ['auth']);
    $router->post('/profile', [ProfileController::class, 'update'], ['auth']);

    // ------------------------------------------------------------------
    // Admin panel
    // ------------------------------------------------------------------
    $admin = ['auth', 'role:admin'];

    $router->get('/admin', [DashboardController::class, 'index'], [...$admin, 'perm:dashboard.view']);
    $router->get('/admin/calendar', [CalendarController::class, 'index'], [...$admin, 'perm:appointments.view']);

    $router->get('/admin/customers', [CustomerController::class, 'index'], [...$admin, 'perm:customers.view']);
    $router->get('/admin/customers/create', [CustomerController::class, 'create'], [...$admin, 'perm:customers.create']);
    $router->post('/admin/customers', [CustomerController::class, 'store'], [...$admin, 'perm:customers.create']);
    $router->get('/admin/customers/{id}', [CustomerController::class, 'show'], [...$admin, 'perm:customers.view']);
    $router->get('/admin/customers/{id}/edit', [CustomerController::class, 'edit'], [...$admin, 'perm:customers.edit']);
    $router->post('/admin/customers/{id}', [CustomerController::class, 'update'], [...$admin, 'perm:customers.edit']);
    $router->post('/admin/customers/{id}/archive', [CustomerController::class, 'archive'], [...$admin, 'perm:customers.archive']);

    $router->get('/admin/pets', [PetController::class, 'index'], [...$admin, 'perm:pets.view']);
    $router->get('/admin/pets/create', [PetController::class, 'create'], [...$admin, 'perm:pets.create']);
    $router->post('/admin/pets', [PetController::class, 'store'], [...$admin, 'perm:pets.create']);
    $router->get('/admin/pets/{id}', [PetController::class, 'show'], [...$admin, 'perm:pets.view']);
    $router->get('/admin/pets/{id}/edit', [PetController::class, 'edit'], [...$admin, 'perm:pets.edit']);
    $router->post('/admin/pets/{id}', [PetController::class, 'update'], [...$admin, 'perm:pets.edit']);
    $router->post('/admin/pets/{id}/archive', [PetController::class, 'archive'], [...$admin, 'perm:pets.archive']);
    $router->post('/admin/pets/{id}/documents', [PetDocumentController::class, 'store'], [...$admin, 'perm:medical_records.create']);
    $router->post('/admin/documents/{id}/delete', [PetDocumentController::class, 'destroy'], [...$admin, 'perm:medical_records.create']);
    $router->get('/admin/documents/{id}/download', [PetDocumentController::class, 'download'], [...$admin, 'perm:medical_records.view']);

    $router->get('/admin/doctors', [DoctorController::class, 'index'], [...$admin, 'perm:doctors.view']);
    $router->get('/admin/doctors/create', [DoctorController::class, 'create'], [...$admin, 'perm:doctors.create']);
    $router->post('/admin/doctors', [DoctorController::class, 'store'], [...$admin, 'perm:doctors.create']);
    $router->get('/admin/doctors/{id}', [DoctorController::class, 'show'], [...$admin, 'perm:doctors.view']);
    $router->get('/admin/doctors/{id}/edit', [DoctorController::class, 'edit'], [...$admin, 'perm:doctors.edit']);
    $router->post('/admin/doctors/{id}', [DoctorController::class, 'update'], [...$admin, 'perm:doctors.edit']);
    $router->get('/admin/doctors/{id}/schedule', [DoctorController::class, 'schedule'], [...$admin, 'perm:doctor_schedules.view']);
    $router->post('/admin/doctors/{id}/schedule', [DoctorController::class, 'saveSchedule'], [...$admin, 'perm:doctor_schedules.configure']);
    $router->post('/admin/doctors/{id}/leaves', [DoctorController::class, 'addLeave'], [...$admin, 'perm:doctor_schedules.configure']);
    $router->post('/admin/doctors/{id}/leaves/{leaveId}/delete', [DoctorController::class, 'deleteLeave'], [...$admin, 'perm:doctor_schedules.configure']);

    $router->get('/admin/appointments', [AppointmentController::class, 'index'], [...$admin, 'perm:appointments.view']);
    $router->get('/admin/appointments/create', [AppointmentController::class, 'create'], [...$admin, 'perm:appointments.create']);
    $router->post('/admin/appointments', [AppointmentController::class, 'store'], [...$admin, 'perm:appointments.create']);
    $router->get('/admin/appointments/{id}', [AppointmentController::class, 'show'], [...$admin, 'perm:appointments.view']);
    $router->post('/admin/appointments/{id}/status', [AppointmentController::class, 'status'], [...$admin, 'perm:appointments.approve']);
    $router->post('/admin/appointments/{id}/visit', [AppointmentController::class, 'recordVisit'], [...$admin, 'perm:medical_records.create']);

    $router->get('/admin/reports', [ReportController::class, 'index'], [...$admin, 'perm:reports.view']);
    $router->get('/admin/reports/export', [ReportController::class, 'export'], [...$admin, 'perm:reports.export']);

    $router->get('/admin/settings', [SettingsController::class, 'edit'], [...$admin, 'perm:settings.view']);
    $router->post('/admin/settings', [SettingsController::class, 'update'], [...$admin, 'perm:settings.edit']);

    $router->get('/admin/activity', [MonitoringController::class, 'index'], [...$admin, 'perm:monitoring.view']);

    $router->get('/admin/backups', [BackupController::class, 'index'], [...$admin, 'perm:backups.view']);
    $router->post('/admin/backups', [BackupController::class, 'create'], [...$admin, 'perm:backups.create']);
    $router->get('/admin/backups/{id}/download', [BackupController::class, 'download'], [...$admin, 'perm:backups.view']);

    // ------------------------------------------------------------------
    // Doctor panel
    // ------------------------------------------------------------------
    $doctor = ['auth', 'role:doctor'];

    $router->get('/doctor', [DoctorPanelController::class, 'index'], [...$doctor, 'perm:dashboard.view']);
    $router->get('/doctor/appointments', [DoctorAppointmentController::class, 'index'], [...$doctor, 'perm:appointments.view']);
    $router->get('/doctor/appointments/{id}', [DoctorAppointmentController::class, 'show'], [...$doctor, 'perm:appointments.view']);
    $router->post('/doctor/appointments/{id}/status', [DoctorAppointmentController::class, 'status'], [...$doctor, 'perm:appointments.approve']);
    $router->post('/doctor/appointments/{id}/visit', [DoctorAppointmentController::class, 'recordVisit'], [...$doctor, 'perm:medical_records.create']);
    $router->post('/doctor/pets/{id}/documents', [PetDocumentController::class, 'store'], [...$doctor, 'perm:medical_records.create']);
    $router->post('/doctor/documents/{id}/delete', [PetDocumentController::class, 'destroy'], [...$doctor, 'perm:medical_records.create']);
    $router->get('/doctor/documents/{id}/download', [PetDocumentController::class, 'download'], [...$doctor, 'perm:medical_records.view']);
    $router->get('/doctor/visits/{id}', [DoctorAppointmentController::class, 'visit'], [...$doctor, 'perm:medical_records.view']);
    $router->get('/doctor/patients', [DoctorPatientController::class, 'index'], [...$doctor, 'perm:customers.view']);
    $router->get('/doctor/patients/{id}', [DoctorPatientController::class, 'show'], [...$doctor, 'perm:customers.view']);
    $router->get('/doctor/schedule', [DoctorScheduleController::class, 'edit'], [...$doctor, 'perm:doctor_schedules.view']);
    $router->post('/doctor/schedule', [DoctorScheduleController::class, 'update'], [...$doctor, 'perm:doctor_schedules.configure']);
    $router->post('/doctor/leaves', [DoctorScheduleController::class, 'addLeave'], [...$doctor, 'perm:doctor_schedules.configure']);
    $router->post('/doctor/leaves/{id}/delete', [DoctorScheduleController::class, 'deleteLeave'], [...$doctor, 'perm:doctor_schedules.configure']);

    // ------------------------------------------------------------------
    // Customer panel
    // ------------------------------------------------------------------
    $customer = ['auth', 'role:customer'];

    $router->get('/customer', [CustomerPanelController::class, 'index'], [...$customer, 'perm:dashboard.view']);
    $router->get('/customer/pets', [CustomerPetController::class, 'index'], [...$customer, 'perm:pets.view']);
    $router->get('/customer/pets/create', [CustomerPetController::class, 'create'], [...$customer, 'perm:pets.create']);
    $router->post('/customer/pets', [CustomerPetController::class, 'store'], [...$customer, 'perm:pets.create']);
    $router->get('/customer/pets/{id}', [CustomerPetController::class, 'show'], [...$customer, 'perm:pets.view']);
    $router->get('/customer/pets/{id}/edit', [CustomerPetController::class, 'edit'], [...$customer, 'perm:pets.edit']);
    $router->post('/customer/pets/{id}', [CustomerPetController::class, 'update'], [...$customer, 'perm:pets.edit']);
    $router->post('/customer/pets/{id}/archive', [CustomerPetController::class, 'archive'], [...$customer, 'perm:pets.archive']);

    $router->get('/customer/appointments', [CustomerAppointmentController::class, 'index'], [...$customer, 'perm:appointments.view']);
    $router->get('/customer/book', [CustomerAppointmentController::class, 'book'], [...$customer, 'perm:appointments.create']);
    $router->post('/customer/book', [CustomerAppointmentController::class, 'store'], [...$customer, 'perm:appointments.create']);
    $router->get('/customer/appointments/{id}', [CustomerAppointmentController::class, 'show'], [...$customer, 'perm:appointments.view']);
    $router->post('/customer/appointments/{id}/cancel', [CustomerAppointmentController::class, 'cancel'], [...$customer, 'perm:appointments.cancel']);
    $router->get('/customer/visits/{id}', [CustomerAppointmentController::class, 'visit'], [...$customer, 'perm:medical_records.view']);
    $router->get('/customer/documents/{id}/download', [PetDocumentController::class, 'download'], [...$customer, 'perm:medical_records.view']);

    // ------------------------------------------------------------------
    // Internal JSON helpers
    // ------------------------------------------------------------------
    $router->get('/api/breeds', [ApiController::class, 'breeds'], ['auth']);
    $router->get('/api/slots', [ApiController::class, 'slots'], ['auth']);
};
