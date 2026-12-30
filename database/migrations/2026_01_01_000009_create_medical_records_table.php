<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('pet_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('doctor_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->text('chief_complaint')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('treatment')->nullable();
            $table->text('notes')->nullable();
            $table->dateTime('recorded_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->index(['pet_id','recorded_at']);
            $table->index('doctor_id');
        });
    }
    public function down(): void { Schema::dropIfExists('medical_records'); }
};
