<?php

declare(strict_types=1);

use App\Core\Database\Schema;

return static function (Schema $schema): void {
    $schema->create('users', static function ($t): void {
        $t->id();
        $t->string('full_name', 150);
        $t->string('mobile', 20)->nullable();
        $t->string('username', 80)->nullable();
        $t->string('email', 190)->nullable();
        $t->string('password', 255);
        $t->boolean('is_active')->default(1);
        $t->boolean('must_change_password')->default(0);
        $t->dateTime('last_login_at')->nullable();
        $t->string('last_login_ip', 45)->nullable();
        $t->timestamps();
        $t->softDeletes();
        $t->unique(['username', 'deleted_at'], 'uq_users_username_active');
        $t->index(['mobile', 'deleted_at'], 'idx_users_mobile_active');
        $t->index(['is_active', 'deleted_at'], 'idx_users_active');
    });

    $schema->create('roles', static function ($t): void {
        $t->id();
        $t->string('slug', 60)->unique();
        $t->string('name_fa', 100);
        $t->string('description', 255)->nullable();
        $t->boolean('is_system')->default(0);
        $t->timestamps();
    });

    $schema->create('permissions', static function ($t): void {
        $t->id();
        $t->string('slug', 100)->unique();
        $t->string('module', 60);
        $t->string('action', 40);
        $t->string('name_fa', 120);
        $t->string('description', 255)->nullable();
    });

    $schema->create('role_permission', static function ($t): void {
        $t->foreignId('role_id', 'roles', 'cascade');
        $t->foreignId('permission_id', 'permissions', 'cascade');
        $t->unique(['role_id', 'permission_id']);
    });

    $schema->create('user_role', static function ($t): void {
        $t->foreignId('user_id', 'users', 'cascade');
        $t->foreignId('role_id', 'roles', 'restrict');
        $t->dateTime('assigned_at')->nullable()->defaultCurrentTimestamp();
        $t->unique(['user_id', 'role_id']);
    });

    $schema->create('sessions', static function ($t): void {
        $t->string('id', 64)->primary();
        $t->bigInteger('user_id')->nullable();
        $t->text('payload')->nullable();
        $t->integer('last_activity');
        $t->string('ip_address', 45)->nullable();
        $t->string('user_agent', 255)->nullable();
        $t->index(['last_activity'], 'idx_sessions_activity');
        $t->index(['user_id'], 'idx_sessions_user');
    });

    $schema->create('login_attempts', static function ($t): void {
        $t->id();
        $t->string('identifier', 150);
        $t->bigInteger('user_id')->nullable();
        $t->string('ip_address', 45)->nullable();
        $t->string('user_agent', 255)->nullable();
        $t->boolean('successful')->default(0);
        $t->string('failure_reason', 50)->nullable();
        $t->dateTime('attempted_at');
        $t->index(['identifier', 'attempted_at'], 'idx_login_attempts_identifier');
        $t->index(['ip_address', 'attempted_at'], 'idx_login_attempts_ip');
    });

    $schema->create('settings', static function ($t): void {
        $t->id();
        $t->string('setting_key', 100)->unique();
        $t->text('setting_value')->nullable();
        $t->string('setting_group', 50)->default('general');
        $t->dateTime('created_at')->nullable();
        $t->dateTime('updated_at')->nullable();
    });

    $schema->create('activity_logs', static function ($t): void {
        $t->id();
        $t->bigInteger('user_id')->nullable();
        $t->string('channel', 30);
        $t->string('action', 60);
        $t->string('entity_type', 60)->nullable();
        $t->bigInteger('entity_id')->nullable();
        $t->string('description', 255)->nullable();
        $t->string('ip_address', 45)->nullable();
        $t->dateTime('created_at')->nullable();
        $t->index(['channel', 'created_at'], 'idx_activity_channel');
        $t->index(['user_id', 'created_at'], 'idx_activity_user');
    });

    $schema->create('audit_logs', static function ($t): void {
        $t->id();
        $t->bigInteger('user_id')->nullable();
        $t->string('action', 80);
        $t->string('entity_type', 60);
        $t->bigInteger('entity_id')->nullable();
        $t->text('before_json')->nullable();
        $t->text('after_json')->nullable();
        $t->string('reason', 255)->nullable();
        $t->string('ip_address', 45)->nullable();
        $t->dateTime('created_at')->nullable();
        $t->index(['entity_type', 'entity_id'], 'idx_audit_entity');
    });

    $schema->create('backup_records', static function ($t): void {
        $t->id();
        $t->string('filename', 190);
        $t->bigInteger('size_bytes')->default(0);
        $t->string('checksum', 64)->nullable();
        $t->string('status', 20)->default('completed');
        $t->string('mode', 20)->default('manual');
        $t->bigInteger('created_by')->nullable();
        $t->dateTime('created_at')->nullable();
    });
};
