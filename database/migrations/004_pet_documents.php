<?php

declare(strict_types=1);

use App\Core\Database\Schema;

return static function (Schema $schema): void {
    $schema->create('pet_documents', static function ($t): void {
        $t->id();
        $t->foreignId('pet_id', 'pets', 'cascade');
        $t->bigInteger('visit_id')->nullable()->references('visits', 'id', 'set null');
        $t->bigInteger('uploaded_by')->nullable();
        $t->string('title', 150);
        $t->string('original_name', 190);
        $t->string('stored_name', 100)->unique();
        $t->string('mime', 100);
        $t->integer('size_bytes');
        $t->enum('category', ['lab', 'imaging', 'prescription', 'consent', 'other'])->default('other');
        $t->dateTime('created_at')->nullable();
        $t->index(['pet_id', 'created_at'], 'idx_documents_pet');
        $t->index(['visit_id'], 'idx_documents_visit');
    });
};
