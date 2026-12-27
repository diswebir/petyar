<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->string('customer_code', 30)->unique();
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('national_code', 15)->nullable();
            $table->string('phone_secondary', 20)->nullable();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('preferred_doctor_id')->nullable()->constrained('doctors')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['last_name','first_name']);
        });
    }
    public function down(): void { Schema::dropIfExists('customers'); }
};
