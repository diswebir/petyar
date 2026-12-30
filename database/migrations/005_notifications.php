<?php

declare(strict_types=1);

use App\Core\Database\Schema;

return static function (Schema $schema): void {
    $schema->create('notifications', static function ($t): void {
        $t->id();
        $t->foreignId('user_id', 'users', 'cascade');
        $t->string('type', 40);
        $t->string('title', 150);
        $t->text('body')->nullable();
        $t->string('link', 190)->nullable();
        $t->string('dedupe_key', 80)->nullable();
        $t->dateTime('read_at')->nullable();
        $t->dateTime('created_at')->nullable();
        $t->unique(['user_id', 'dedupe_key'], 'uq_notifications_dedupe');
        $t->index(['user_id', 'read_at'], 'idx_notifications_unread');
        $t->index(['created_at'], 'idx_notifications_created');
    });
};
