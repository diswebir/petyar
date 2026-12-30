<?php
namespace App\Modules\Monitoring\Services;
use App\Modules\Monitoring\Models\AuditLog;
use Illuminate\Support\Facades\Log;
/** Append-only before/after audit trail with sanitized values (BR-039). Never throws. */
class AuditLogger
{
    public function __construct(private SensitiveDataSanitizer $sanitizer) {}

    public function log(string $event, string $auditableType, int|string $auditableId, ?array $oldValues = null, ?array $newValues = null, ?string $reason = null): ?AuditLog
    {
        try {
            $user = auth()->user();
            $request = request();
            return AuditLog::create([
                'auditable_type' => $auditableType,
                'auditable_id' => $auditableId,
                'event' => $event,
                'actor_user_id' => $user?->id,
                'actor_role' => $user ? ($user->primaryRoleSlug() ?? 'system') : 'system',
                'old_values' => $oldValues !== null ? $this->sanitizer->sanitize($oldValues) : null,
                'new_values' => $newValues !== null ? $this->sanitizer->sanitize($newValues) : null,
                'reason' => $reason !== null ? $this->sanitizer->sanitizeMessage($reason) : null,
                'ip_address' => $request?->ip(),
                'correlation_id' => $request?->attributes->get('correlation_id'),
            ]);
        } catch (\Throwable $e) {
            try {
                Log::warning('audit_log_fallback', ['event' => $event, 'auditable' => $auditableType . ':' . $auditableId, 'error' => $e->getMessage()]);
            } catch (\Throwable $ignored) {
            }
            return null;
        }
    }
}
