<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('login_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('identifier', 80)->index();
            $table->string('ip_address', 45)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->boolean('successful')->default(false);
            $table->timestamp('created_at')->useCurrent();
            $table->index(['identifier', 'ip_address', 'created_at'], 'idx_login_attempts_key');
        });
        // Soft-delete-aware mobile uniqueness: only one ACTIVE (non-deleted) user per mobile.
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['mobile']);
        });
        if (DB::connection()->getDriverName() === 'sqlite') {
            // SQLite: partial unique index (equivalent semantics, no generated column needed).
            DB::statement('CREATE UNIQUE INDEX users_active_mobile_unique ON users (mobile) WHERE deleted_at IS NULL');
        } else {
            $expr = 'IF(deleted_at IS NULL, mobile, NULL)';
            Schema::table('users', function (Blueprint $table) use ($expr) {
                $table->string('active_mobile', 20)->nullable()->generatedAs($expr, true);
            });
            Schema::table('users', function (Blueprint $table) {
                $table->unique('active_mobile');
            });
        }
    }
    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::statement('DROP INDEX IF EXISTS users_active_mobile_unique');
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['active_mobile']);
                $table->dropColumn('active_mobile');
            });
        }
        Schema::table('users', function (Blueprint $table) {
            $table->unique('mobile');
        });
        Schema::dropIfExists('login_attempts');
    }
};
