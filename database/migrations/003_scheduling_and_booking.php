<?php

declare(strict_types=1);

use App\Core\Database\Schema;

return static function (Schema $schema): void {
    $schema->create('clinic_schedules', static function ($t): void {
        $t->id();
        $t->smallInteger('weekday');
        $t->boolean('is_open')->default(1);
        $t->time('open_time')->default('09:00:00');
        $t->time('close_time')->default('19:00:00');
        $t->unique(['weekday'], 'uq_clinic_schedule_weekday');
    });

    $schema->create('holidays_and_exceptions', static function ($t): void {
        $t->id();
        $t->date('date');
        $t->string('title', 120);
        $t->boolean('is_closed')->default(1);
        $t->time('open_time')->nullable();
        $t->time('close_time')->nullable();
        $t->dateTime('created_at')->nullable();
        $t->unique(['date'], 'uq_holiday_date');
    });

    $schema->create('doctor_schedules', static function ($t): void {
        $t->id();
        $t->foreignId('doctor_id', 'doctors', 'cascade');
        $t->smallInteger('weekday');
        $t->boolean('is_active')->default(1);
        $t->time('start_time')->default('09:00:00');
        $t->time('end_time')->default('17:00:00');
        $t->smallInteger('slot_duration')->nullable();
        $t->unique(['doctor_id', 'weekday'], 'uq_doctor_schedule_weekday');
        $t->index(['doctor_id'], 'idx_doctor_schedules_doctor');
    });

    $schema->create('doctor_leaves_and_exceptions', static function ($t): void {
        $t->id();
        $t->foreignId('doctor_id', 'doctors', 'cascade');
        $t->date('date');
        $t->boolean('is_available')->default(0);
        $t->time('start_time')->nullable();
        $t->time('end_time')->nullable();
        $t->string('reason', 255)->nullable();
        $t->dateTime('created_at')->nullable();
        $t->unique(['doctor_id', 'date'], 'uq_doctor_leave_date');
    });

    $schema->create('visit_types', static function ($t): void {
        $t->id();
        $t->string('name_fa', 80)->unique();
        $t->smallInteger('duration_minutes')->default(30);
        $t->smallInteger('buffer_minutes')->default(5);
        $t->string('color', 20)->nullable();
        $t->boolean('is_active')->default(1);
        $t->integer('sort_order')->default(0);
    });

    $schema->create('appointments', static function ($t): void {
        $t->id();
        $t->string('appointment_code', 30)->unique();
        $t->foreignId('customer_id', 'customers', 'restrict');
        $t->foreignId('pet_id', 'pets', 'restrict');
        $t->foreignId('doctor_id', 'doctors', 'restrict');
        $t->foreignId('visit_type_id', 'visit_types', 'restrict');
        $t->date('appointment_date');
        $t->time('start_time');
        $t->time('end_time');
        $t->smallInteger('duration_minutes');
        $t->smallInteger('buffer_minutes')->default(0);
        $t->time('blocked_until');
        $t->enum('status', ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'rejected', 'no_show', 'expired'])->default('pending');
        $t->enum('source', ['customer_panel', 'doctor_panel', 'admin_panel', 'recurring'])->default('admin_panel');
        $t->text('customer_notes')->nullable();
        $t->text('internal_notes')->nullable();
        $t->string('cancellation_reason', 500)->nullable();
        $t->bigInteger('cancelled_by')->nullable();
        $t->dateTime('expires_at')->nullable();
        $t->bigInteger('created_by')->nullable();
        $t->timestamps();
        $t->index(['doctor_id', 'appointment_date', 'status'], 'idx_apt_doctor_date_status');
        $t->index(['customer_id', 'appointment_date'], 'idx_apt_customer_date');
        $t->index(['pet_id', 'appointment_date'], 'idx_apt_pet_date');
        $t->index(['appointment_date', 'status'], 'idx_apt_date_status');
        $t->index(['status', 'expires_at'], 'idx_apt_pending_expiry');
    });

    $schema->create('appointment_status_history', static function ($t): void {
        $t->id();
        $t->foreignId('appointment_id', 'appointments', 'cascade');
        $t->string('from_status', 30)->nullable();
        $t->string('to_status', 30);
        $t->bigInteger('changed_by')->nullable();
        $t->string('reason', 255)->nullable();
        $t->dateTime('created_at')->nullable();
        $t->index(['appointment_id'], 'idx_apt_history_appointment');
    });

    $schema->create('visits', static function ($t): void {
        $t->id();
        $t->bigInteger('appointment_id')->unique()->references('appointments', 'id', 'cascade');
        $t->foreignId('customer_id', 'customers', 'restrict');
        $t->foreignId('pet_id', 'pets', 'restrict');
        $t->foreignId('doctor_id', 'doctors', 'restrict');
        $t->date('visit_date');
        $t->text('chief_complaint')->nullable();
        $t->text('examination')->nullable();
        $t->text('diagnosis')->nullable();
        $t->text('treatment')->nullable();
        $t->text('prescription')->nullable();
        $t->text('notes')->nullable();
        $t->decimal('weight', 6, 2)->nullable();
        $t->enum('outcome', ['treated', 'follow_up', 'referred'])->default('treated');
        $t->bigInteger('created_by')->nullable();
        $t->dateTime('created_at')->nullable();
        $t->index(['pet_id', 'visit_date'], 'idx_visits_pet_date');
        $t->index(['doctor_id', 'visit_date'], 'idx_visits_doctor_date');
    });

    $schema->create('medical_record_entries', static function ($t): void {
        $t->id();
        $t->foreignId('pet_id', 'pets', 'cascade');
        $t->foreignId('visit_id', 'visits', 'restrict');
        $t->string('entry_type', 40);
        $t->string('title', 150);
        $t->text('body')->nullable();
        $t->dateTime('created_at')->nullable();
        $t->index(['pet_id', 'created_at'], 'idx_medical_entries_pet');
    });
};
