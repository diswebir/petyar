<?php

declare(strict_types=1);

use App\Core\Database\Schema;

return static function (Schema $schema): void {
    $schema->create('customers', static function ($t): void {
        $t->id();
        $t->bigInteger('user_id')->nullable()->references('users', 'id', 'set null');
        $t->string('full_name', 150);
        $t->string('mobile', 20);
        $t->string('national_code', 10)->nullable();
        $t->string('phone', 20)->nullable();
        $t->string('address', 500)->nullable();
        $t->text('notes')->nullable();
        $t->boolean('is_active')->default(1);
        $t->timestamps();
        $t->softDeletes();
        $t->index(['mobile'], 'idx_customers_mobile');
        $t->index(['user_id'], 'idx_customers_user');
        $t->index(['full_name'], 'idx_customers_name');
    });

    $schema->create('doctors', static function ($t): void {
        $t->id();
        $t->bigInteger('user_id')->references('users', 'id', 'cascade');
        $t->string('full_name', 150);
        $t->string('specialty', 120)->nullable();
        $t->string('medical_code', 50)->nullable();
        $t->text('bio')->nullable();
        $t->string('color', 20)->nullable();
        $t->boolean('is_active')->default(1);
        $t->timestamps();
        $t->softDeletes();
        $t->unique(['user_id'], 'uq_doctors_user');
    });

    $schema->create('doctor_customer_assignments', static function ($t): void {
        $t->id();
        $t->foreignId('doctor_id', 'doctors', 'cascade');
        $t->foreignId('customer_id', 'customers', 'cascade');
        $t->bigInteger('assigned_by')->nullable();
        $t->boolean('is_current')->default(1);
        $t->dateTime('assigned_at')->nullable()->defaultCurrentTimestamp();
        $t->unique(['customer_id', 'is_current'], 'uq_current_doctor_per_customer');
        $t->index(['doctor_id'], 'idx_assignments_doctor');
    });

    $schema->create('pet_types', static function ($t): void {
        $t->id();
        $t->string('name_fa', 80)->unique();
        $t->boolean('is_active')->default(1);
        $t->integer('sort_order')->default(0);
    });

    $schema->create('pet_breeds', static function ($t): void {
        $t->id();
        $t->foreignId('pet_type_id', 'pet_types', 'cascade');
        $t->string('name_fa', 100);
        $t->boolean('is_active')->default(1);
        $t->unique(['pet_type_id', 'name_fa'], 'uq_breed_per_type');
    });

    $schema->create('pets', static function ($t): void {
        $t->id();
        $t->foreignId('customer_id', 'customers', 'restrict');
        $t->string('name', 80);
        $t->foreignId('pet_type_id', 'pet_types', 'restrict');
        $t->bigInteger('breed_id')->nullable()->references('pet_breeds', 'id', 'set null');
        $t->enum('gender', ['male', 'female', 'unknown'])->default('unknown');
        $t->date('birth_date')->nullable();
        $t->decimal('weight', 6, 2)->nullable();
        $t->string('color', 50)->nullable();
        $t->string('microchip_code', 50)->nullable();
        $t->enum('visit_status', ['unvisited', 'visited'])->default('unvisited');
        $t->text('notes')->nullable();
        $t->boolean('is_active')->default(1);
        $t->timestamps();
        $t->softDeletes();
        $t->index(['customer_id'], 'idx_pets_customer');
        $t->index(['pet_type_id'], 'idx_pets_type');
        $t->index(['visit_status'], 'idx_pets_visit_status');
    });

    $schema->create('pet_passports', static function ($t): void {
        $t->id();
        $t->foreignId('pet_id', 'pets', 'cascade');
        $t->string('passport_number', 50);
        $t->date('issued_at')->nullable();
        $t->date('expires_at')->nullable();
        $t->dateTime('created_at')->nullable();
        $t->unique(['pet_id'], 'uq_passport_pet');
    });

    $schema->create('insurance_records', static function ($t): void {
        $t->id();
        $t->foreignId('pet_id', 'pets', 'cascade');
        $t->string('provider', 120);
        $t->string('policy_number', 60);
        $t->date('starts_at')->nullable();
        $t->date('expires_at')->nullable();
        $t->boolean('is_active')->default(1);
        $t->dateTime('created_at')->nullable();
        $t->index(['pet_id'], 'idx_insurance_pet');
    });
};
