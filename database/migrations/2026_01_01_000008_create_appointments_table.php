<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('pet_id')->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('doctor_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->date('appointment_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('status', ['pending','confirmed','cancelled','completed','no_show'])->default('pending');
            $table->string('reason', 255)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->index(['doctor_id','appointment_date','status']);
            $table->index(['customer_id','appointment_date']);
            $table->index(['pet_id','appointment_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('appointments'); }
};
