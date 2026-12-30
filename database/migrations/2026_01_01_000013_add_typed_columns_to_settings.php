<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('value_type', 20)->default('string')->after('type');
            $table->boolean('is_public')->default(false)->after('value_type');
            $table->boolean('is_encrypted')->default(false)->after('is_public');
            $table->string('description_fa', 255)->nullable()->after('is_encrypted');
            $table->foreignId('updated_by')->nullable()->after('description_fa')->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->index('group', 'idx_settings_group');
        });
    }
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropForeign(['updated_by']);
            $table->dropIndex('idx_settings_group');
            $table->dropColumn(['value_type', 'is_public', 'is_encrypted', 'description_fa', 'updated_by']);
        });
    }
};
