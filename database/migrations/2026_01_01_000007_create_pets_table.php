<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('pet_type_id')->nullable()->constrained('pet_types')->nullOnDelete()->cascadeOnUpdate();
            $table->string('name', 100);
            $table->string('breed', 100)->nullable();
            $table->enum('gender', ['male','female','unknown'])->nullable();
            $table->date('birth_date')->nullable();
            $table->string('color', 60)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_archived')->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->index('customer_id');
        });
    }
    public function down(): void { Schema::dropIfExists('pets'); }
};
