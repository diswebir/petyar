<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->enum('channel', ['system', 'activity', 'auth', 'error', 'booking', 'backup'])->default('activity')->after('id');
            $table->enum('level', ['info', 'warning', 'error', 'critical'])->default('info')->after('channel');
            $table->string('module', 60)->default('core')->after('level');
            $table->enum('status', ['success', 'failed', 'denied'])->default('success')->after('module');
            $table->foreignId('actor_user_id')->nullable()->after('status')->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('actor_role', 30)->default('system')->after('actor_user_id');
            $table->string('message', 500)->nullable()->after('actor_role');
            $table->json('context')->nullable()->after('message');
            $table->string('correlation_id', 36)->nullable()->after('user_agent');
            $table->index(['channel', 'created_at'], 'idx_act_channel_created');
            $table->index(['actor_user_id', 'created_at'], 'idx_act_actor_created');
            $table->index(['module', 'action', 'created_at'], 'idx_act_module_action');
            $table->index(['status', 'created_at'], 'idx_act_status');
        });
        DB::table('activity_logs')->update(['actor_user_id' => DB::raw('user_id')]);
        DB::table('activity_logs')->whereNotNull('description')->update(['message' => DB::raw('substr(description, 1, 500)')]);

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('auditable_type', 80);
            $table->unsignedBigInteger('auditable_id');
            $table->enum('event', ['created', 'updated', 'amended', 'archived', 'restored', 'permission_changed', 'setting_changed']);
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('actor_role', 30)->default('system');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('reason', 500)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('correlation_id', 36)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['auditable_type', 'auditable_id', 'created_at'], 'idx_audit_subject');
            $table->index(['actor_user_id', 'created_at'], 'idx_audit_actor');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('idx_act_channel_created');
            $table->dropIndex('idx_act_actor_created');
            $table->dropIndex('idx_act_module_action');
            $table->dropIndex('idx_act_status');
            $table->dropForeign(['actor_user_id']);
            $table->dropColumn(['channel', 'level', 'module', 'status', 'actor_user_id', 'actor_role', 'message', 'context', 'correlation_id']);
        });
    }
};
