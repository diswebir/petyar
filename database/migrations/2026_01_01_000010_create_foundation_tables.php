<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uploaded_files', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('disk', 30)->default('private');
            $table->string('relative_path', 500);
            $table->string('original_name', 255);
            $table->string('mime_type', 100);
            $table->string('extension', 16);
            $table->unsignedBigInteger('size_bytes');
            $table->char('checksum_sha256', 64);
            $table->string('category', 40)->default('other');
            $table->string('owner_type', 80)->nullable();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();
            $table->softDeletes();
            $table->index(['owner_type','owner_id'], 'idx_files_owner');
            $table->index('category', 'idx_files_category');
        });
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('type', 60);
            $table->string('title', 150);
            $table->string('body', 500)->nullable();
            $table->string('action_url', 255)->nullable();
            $table->enum('severity', ['info','success','warning','danger'])->default('info');
            $table->dateTime('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id','read_at','created_at'], 'idx_notif_user_read');
        });
        Schema::create('code_sequences', function (Blueprint $table) {
            $table->id();
            $table->string('prefix', 20);
            $table->integer('jalali_year')->default(0);
            $table->unsignedBigInteger('current_value')->default(0);
            $table->timestamps();
            $table->unique(['prefix','jalali_year']);
        });
        Schema::table('pets', function (Blueprint $table) {
            $table->string('pet_code', 30)->nullable()->unique()->after('id');
        });
    }
    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) { $table->dropColumn('pet_code'); });
        Schema::dropIfExists('code_sequences');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('uploaded_files');
    }
};
