<?php
declare(strict_types=1);
/**
 * Installed-mode routes. Format: [method, pattern, 'Module\Controller@method', middleware[]]
 * Every route MUST declare auth + permission middleware (Default-Deny) except login/root handled explicitly.
 */
$auth = ['auth'];
$perm = static fn(string $slug): array => ['auth', 'permission:' . $slug];

return [
    ['GET', '/', 'Dashboard\DashboardController@root'],

    // Auth (public login; others require auth)
    ['GET', '/login', 'Auth\AuthController@showLogin'],
    ['POST', '/login', 'Auth\AuthController@login'],
    ['POST', '/logout', 'Auth\AuthController@logout'],
    ['GET', '/change-password', 'Auth\AuthController@showChangePassword'],
    ['POST', '/change-password', 'Auth\AuthController@changePassword'],

    // Private files (ownership checked in controller)
    ['GET', '/files/{uuid}', 'Shared\FileController@download', $auth], // auth only; ownership enforced in controller

    // Notifications
    ['GET', '/notifications', 'Dashboard\DashboardController@notifications', $perm('notifications.view')],
    ['POST', '/notifications/{id}/read', 'Dashboard\DashboardController@markNotificationRead', $perm('notifications.view')],
    ['POST', '/notifications/read-all', 'Dashboard\DashboardController@markAllNotificationsRead', $perm('notifications.view')],

    // Slots API (used by all booking forms)
    ['GET', '/api/slots', 'Booking\BookingController@slots', $perm('appointments.create')],

    // ---------- Admin ----------
    ['GET', '/admin', 'Dashboard\DashboardController@root', $perm('dashboard.view')],
    ['GET', '/admin/dashboard', 'Dashboard\DashboardController@adminDashboard', $perm('dashboard.view')],

    ['GET', '/admin/customers', 'Customers\CustomerController@index', $perm('customers.view')],
    ['GET', '/admin/customers/create', 'Customers\CustomerController@create', $perm('customers.create')],
    ['POST', '/admin/customers', 'Customers\CustomerController@store', $perm('customers.create')],
    ['GET', '/admin/customers/{id}', 'Customers\CustomerController@show', $perm('customers.view')],
    ['GET', '/admin/customers/{id}/edit', 'Customers\CustomerController@edit', $perm('customers.edit')],
    ['POST', '/admin/customers/{id}/update', 'Customers\CustomerController@update', $perm('customers.edit')],
    ['POST', '/admin/customers/{id}/archive', 'Customers\CustomerController@archive', $perm('customers.archive')],
    ['POST', '/admin/customers/{id}/restore', 'Customers\CustomerController@restore', $perm('customers.archive')],
    ['POST', '/admin/customers/{id}/notes', 'Customers\CustomerController@addNote', $perm('customer_notes.create')],
    ['POST', '/admin/customers/{id}/notes/{noteId}/delete', 'Customers\CustomerController@deleteNote', $perm('customer_notes.delete')],
    ['POST', '/admin/customers/{id}/assign-doctor', 'Customers\CustomerController@assignDoctor', $perm('doctor_assignments.edit')],
    ['GET', '/admin/customers/{id}/pets/create', 'Pets\PetController@adminCreate', $perm('pets.create')],
    ['POST', '/admin/customers/{id}/pets', 'Pets\PetController@adminStore', $perm('pets.create')],

    ['GET', '/admin/doctors', 'Doctors\DoctorController@index', $perm('doctors.view')],
    ['GET', '/admin/doctors/create', 'Doctors\DoctorController@create', $perm('doctors.create')],
    ['POST', '/admin/doctors', 'Doctors\DoctorController@store', $perm('doctors.create')],
    ['GET', '/admin/doctors/{id}', 'Doctors\DoctorController@show', $perm('doctors.view')],
    ['GET', '/admin/doctors/{id}/edit', 'Doctors\DoctorController@edit', $perm('doctors.edit')],
    ['POST', '/admin/doctors/{id}/update', 'Doctors\DoctorController@update', $perm('doctors.edit')],
    ['POST', '/admin/doctors/{id}/archive', 'Doctors\DoctorController@archive', $perm('doctors.archive')],
    ['POST', '/admin/doctors/{id}/restore', 'Doctors\DoctorController@restore', $perm('doctors.archive')],
    ['GET', '/admin/doctors/{id}/schedule', 'Scheduling\SchedulingController@adminDoctorSchedule', $perm('doctor_schedules.view')],
    ['POST', '/admin/doctors/{id}/schedule', 'Scheduling\SchedulingController@adminDoctorScheduleStore', $perm('doctor_schedules.create')],
    ['POST', '/admin/doctor-schedules/{id}/update', 'Scheduling\SchedulingController@adminDoctorScheduleUpdate', $perm('doctor_schedules.edit')],
    ['POST', '/admin/doctor-schedules/{id}/delete', 'Scheduling\SchedulingController@adminDoctorScheduleDelete', $perm('doctor_schedules.delete')],
    ['POST', '/admin/doctors/{id}/leaves', 'Scheduling\SchedulingController@adminLeaveStore', $perm('doctor_schedules.create')],
    ['POST', '/admin/doctor-leaves/{id}/delete', 'Scheduling\SchedulingController@adminLeaveDelete', $perm('doctor_schedules.delete')],

    ['GET', '/admin/users', 'Settings\SettingsController@users', $perm('users.view')],
    ['POST', '/admin/users/{id}/reset-password', 'Settings\SettingsController@resetPassword', $perm('users.reset_password')],
    ['POST', '/admin/users/{id}/toggle-active', 'Settings\SettingsController@toggleUserActive', $perm('users.toggle_active')],

    ['GET', '/admin/pets', 'Pets\PetController@index', $perm('pets.view')],
    ['GET', '/admin/pets/{id}', 'Pets\PetController@adminShow', $perm('pets.view')],
    ['POST', '/admin/pets/{id}/archive', 'Pets\PetController@archive', $perm('pets.archive')],
    ['GET', '/admin/taxonomy', 'Pets\PetController@taxonomy', $perm('pet_taxonomy.view')],
    ['POST', '/admin/taxonomy/types', 'Pets\PetController@createType', $perm('pet_taxonomy.create')],
    ['POST', '/admin/taxonomy/types/{id}/delete', 'Pets\PetController@deleteType', $perm('pet_taxonomy.delete')],
    ['POST', '/admin/taxonomy/types/{id}/toggle', 'Pets\PetController@toggleType', $perm('pet_taxonomy.edit')],
    ['POST', '/admin/taxonomy/breeds', 'Pets\PetController@createBreed', $perm('pet_taxonomy.create')],
    ['POST', '/admin/taxonomy/breeds/{id}/delete', 'Pets\PetController@deleteBreed', $perm('pet_taxonomy.delete')],

    ['GET', '/admin/schedules', 'Scheduling\SchedulingController@adminClinic', $perm('clinic_schedules.view')],
    ['POST', '/admin/schedules/clinic', 'Scheduling\SchedulingController@createClinic', $perm('clinic_schedules.create')],
    ['POST', '/admin/schedules/clinic/{id}/update', 'Scheduling\SchedulingController@updateClinic', $perm('clinic_schedules.edit')],
    ['POST', '/admin/schedules/clinic/{id}/delete', 'Scheduling\SchedulingController@deleteClinic', $perm('clinic_schedules.delete')],
    ['POST', '/admin/schedules/holidays', 'Scheduling\SchedulingController@createHoliday', $perm('clinic_schedules.create')],
    ['POST', '/admin/schedules/holidays/{id}/delete', 'Scheduling\SchedulingController@deleteHoliday', $perm('clinic_schedules.delete')],
    ['POST', '/admin/schedules/visit-types', 'Scheduling\SchedulingController@saveVisitType', $perm('clinic_schedules.configure')],
    ['POST', '/admin/schedules/visit-types/{id}/delete', 'Scheduling\SchedulingController@deleteVisitType', $perm('clinic_schedules.configure')],

    ['GET', '/admin/appointments', 'Booking\BookingController@adminIndex', $perm('appointments.view')],
    ['GET', '/admin/appointments/create', 'Booking\BookingController@adminCreate', $perm('appointments.create')],
    ['POST', '/admin/appointments', 'Booking\BookingController@adminStore', $perm('appointments.create')],
    ['GET', '/admin/appointments/{id}', 'Booking\BookingController@adminShow', $perm('appointments.view')],
    ['POST', '/admin/appointments/{id}/reschedule', 'Booking\BookingController@adminReschedule', $perm('appointments.edit')],
    ['POST', '/admin/appointments/{id}/confirm', 'Booking\BookingController@confirm', $perm('appointments.approve')],
    ['POST', '/admin/appointments/{id}/reject', 'Booking\BookingController@reject', $perm('appointments.approve')],
    ['POST', '/admin/appointments/{id}/cancel', 'Booking\BookingController@cancel', $perm('appointments.cancel')],
    ['POST', '/admin/appointments/{id}/start', 'Booking\BookingController@start', $perm('appointments.approve')],
    ['POST', '/admin/appointments/{id}/no-show', 'Booking\BookingController@noShow', $perm('appointments.mark_no_show')],
    ['GET', '/admin/appointments/{id}/complete', 'Medical\MedicalController@completeForm', $perm('appointments.complete')],
    ['POST', '/admin/appointments/{id}/complete', 'Medical\MedicalController@completeSubmit', $perm('appointments.complete')],
    ['GET', '/admin/calendar', 'Booking\BookingController@adminCalendar', $perm('appointments.view')],
    ['GET', '/admin/recurring', 'Booking\BookingController@adminRecurring', $perm('recurring_bookings.view')],
    ['POST', '/admin/recurring/{id}/cancel', 'Booking\BookingController@cancelSeries', $perm('recurring_bookings.cancel')],

    ['GET', '/admin/reports', 'Reporting\ReportingController@index', $perm('reports.view')],
    ['GET', '/admin/reports/export', 'Reporting\ReportingController@exportCsv', $perm('reports.export')],
    ['GET', '/admin/logs', 'Monitoring\MonitoringController@index', $perm('monitoring.view')],
    ['GET', '/admin/logs/export', 'Monitoring\MonitoringController@exportCsv', $perm('monitoring.export')],

    ['GET', '/admin/settings', 'Settings\SettingsController@index', $perm('settings.view')],
    ['POST', '/admin/settings', 'Settings\SettingsController@update', $perm('settings.edit')],
    ['GET', '/admin/roles', 'Settings\SettingsController@roles', $perm('roles.view')],
    ['POST', '/admin/roles/{id}/permissions', 'Settings\SettingsController@updateRolePermissions', $perm('roles.edit')],

    ['GET', '/admin/backups', 'Backup\BackupController@index', $perm('backups.view')],
    ['POST', '/admin/backups', 'Backup\BackupController@create', $perm('backups.create')],
    ['POST', '/admin/backups/passphrase', 'Backup\BackupController@setPassphrase', $perm('backups.configure')],
    ['GET', '/admin/backups/{id}/download', 'Backup\BackupController@download', $perm('backups.download')],
    ['POST', '/admin/backups/{id}/delete', 'Backup\BackupController@delete', $perm('backups.configure')],
    ['POST', '/admin/backups/{id}/verify', 'Backup\BackupController@verify', $perm('backups.view')],

    // ---------- Doctor ----------
    ['GET', '/doctor/dashboard', 'Dashboard\DashboardController@doctorDashboard', $perm('dashboard.view')],
    ['GET', '/doctor/appointments', 'Booking\BookingController@doctorIndex', $perm('appointments.view')],
    ['GET', '/doctor/appointments/{id}', 'Booking\BookingController@doctorShow', $perm('appointments.view')],
    ['GET', '/doctor/appointments/create', 'Booking\BookingController@doctorCreate', $perm('appointments.create')],
    ['POST', '/doctor/appointments', 'Booking\BookingController@doctorStore', $perm('appointments.create')],
    ['POST', '/doctor/appointments/{id}/confirm', 'Booking\BookingController@confirm', $perm('appointments.approve')],
    ['POST', '/doctor/appointments/{id}/reject', 'Booking\BookingController@reject', $perm('appointments.approve')],
    ['POST', '/doctor/appointments/{id}/cancel', 'Booking\BookingController@cancel', $perm('appointments.cancel')],
    ['POST', '/doctor/appointments/{id}/start', 'Booking\BookingController@start', $perm('appointments.approve')],
    ['POST', '/doctor/appointments/{id}/no-show', 'Booking\BookingController@noShow', $perm('appointments.mark_no_show')],
    ['GET', '/doctor/appointments/{id}/complete', 'Medical\MedicalController@completeForm', $perm('appointments.complete')],
    ['POST', '/doctor/appointments/{id}/complete', 'Medical\MedicalController@completeSubmit', $perm('appointments.complete')],
    ['GET', '/doctor/calendar', 'Booking\BookingController@doctorCalendar', $perm('appointments.view')],
    ['GET', '/doctor/customers', 'Customers\CustomerController@doctorIndex', $perm('customers.view')],
    ['GET', '/doctor/customers/{id}', 'Customers\CustomerController@doctorShow', $perm('customers.view')],
    ['GET', '/doctor/schedule', 'Scheduling\SchedulingController@doctorOwn', $perm('doctor_schedules.view')],
    ['POST', '/doctor/schedule', 'Scheduling\SchedulingController@doctorScheduleStore', $perm('doctor_schedules.create')],
    ['POST', '/doctor/schedule/{id}/update', 'Scheduling\SchedulingController@doctorScheduleUpdate', $perm('doctor_schedules.edit')],
    ['POST', '/doctor/schedule/{id}/delete', 'Scheduling\SchedulingController@doctorScheduleDelete', $perm('doctor_schedules.delete')],
    ['POST', '/doctor/leaves', 'Scheduling\SchedulingController@doctorLeaveStore', $perm('doctor_schedules.create')],
    ['POST', '/doctor/leaves/{id}/delete', 'Scheduling\SchedulingController@doctorLeaveDelete', $perm('doctor_schedules.delete')],
    ['GET', '/doctor/recurring', 'Booking\BookingController@doctorRecurring', $perm('recurring_bookings.view')],
    ['POST', '/doctor/recurring/{id}/cancel', 'Booking\BookingController@cancelSeries', $perm('recurring_bookings.cancel')],
    ['GET', '/doctor/reports', 'Reporting\ReportingController@index', $perm('reports.view')],
    ['GET', '/doctor/reports/export', 'Reporting\ReportingController@exportCsv', $perm('reports.export')],

    // ---------- Customer ----------
    ['GET', '/customer/dashboard', 'Dashboard\DashboardController@customerDashboard', $perm('dashboard.view')],
    ['GET', '/customer/pets', 'Pets\PetController@customerIndex', $perm('pets.view')],
    ['GET', '/customer/pets/create', 'Pets\PetController@customerCreate', $perm('pets.create')],
    ['POST', '/customer/pets', 'Pets\PetController@customerStore', $perm('pets.create')],
    ['GET', '/customer/pets/{id}', 'Medical\MedicalController@petMedicalPage', $perm('pets.view')],
    ['GET', '/customer/pets/{id}/edit', 'Pets\PetController@customerEdit', $perm('pets.edit')],
    ['POST', '/customer/pets/{id}/update', 'Pets\PetController@customerUpdate', $perm('pets.edit')],
    ['POST', '/customer/pets/{id}/archive', 'Pets\PetController@customerArchive', $perm('pets.archive')],
    ['POST', '/customer/pets/{id}/avatar', 'Pets\PetController@customerAvatar', $perm('pets.edit')],
    ['GET', '/customer/book', 'Booking\BookingController@customerBookForm', $perm('appointments.create')],
    ['POST', '/customer/book', 'Booking\BookingController@customerBookStore', $perm('appointments.create')],
    ['GET', '/customer/appointments', 'Booking\BookingController@customerIndex', $perm('appointments.view')],
    ['GET', '/customer/appointments/{id}', 'Booking\BookingController@customerShow', $perm('appointments.view')],
    ['POST', '/customer/appointments/{id}/cancel', 'Booking\BookingController@cancel', $perm('appointments.cancel')],
    ['GET', '/customer/history', 'Medical\MedicalController@customerHistory', $perm('appointments.view')],
    ['GET', '/customer/profile', 'Customers\CustomerController@customerProfile', $perm('customers.view')],
    ['POST', '/customer/profile/update', 'Customers\CustomerController@customerProfileUpdate', $perm('customers.edit')],
    ['GET', '/customer/recurring', 'Booking\BookingController@customerRecurring', $perm('recurring_bookings.view')],
    ['POST', '/customer/recurring/{id}/cancel', 'Booking\BookingController@cancelSeries', $perm('recurring_bookings.cancel')],

    // ---------- Medical / documents (shared, scoped in controller) ----------
    ['GET', '/pets/{id}/medical', 'Medical\MedicalController@petMedicalPage', $perm('medical_records.view')],
    ['POST', '/pets/{id}/vaccinations', 'Medical\MedicalController@addVaccination', $perm('medical_records.create')],
    ['POST', '/pets/{id}/allergies', 'Medical\MedicalController@addAllergy', $perm('medical_records.create')],
    ['POST', '/pets/{id}/allergies/{allergyId}/toggle', 'Medical\MedicalController@toggleAllergy', $perm('medical_records.create')],
    ['POST', '/pets/{id}/diseases/{diseaseId}/status', 'Medical\MedicalController@updateDiseaseStatus', $perm('medical_records.create')],
    ['POST', '/visits/{visitId}/amend', 'Medical\MedicalController@amendVisit', $perm('medical_records.amend')],
    ['POST', '/pets/{id}/insurance', 'Medical\MedicalController@addInsurance', $perm('pet_documents.create')],
    ['POST', '/pets/{id}/insurance/{insuranceId}/delete', 'Medical\MedicalController@deleteInsurance', $perm('pet_documents.delete')],
    ['POST', '/pets/{id}/passport', 'Medical\MedicalController@savePassport', $perm('pet_documents.create')],
    ['POST', '/pets/{id}/documents', 'Medical\MedicalController@uploadDocument', $perm('pet_documents.create')],
    ['POST', '/pets/{id}/documents/{docId}/delete', 'Medical\MedicalController@deleteDocument', $perm('pet_documents.delete')],
];
