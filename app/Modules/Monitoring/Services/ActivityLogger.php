<?php
namespace App\Modules\Monitoring\Services;
use App\Models\ActivityLog;
use App\Modules\Monitoring\Enums\LogChannel;
use Illuminate\Support\Facades\Log;
/**
 * Writes operational activity rows (6 channels). Dual-writes legacy columns
 * (user_id/action/subject/description) so existing consumers keep working.
 * Never throws: on DB failure it falls back to laravel.log.
 */
class ActivityLogger
{
    public function __construct(private SensitiveDataSanitizer $sanitizer) {}

    public function log(
        LogChannel|string $channel,
        string $action,
        ?string $message = null,
        mixed $subject = null,
        ?array $context = null,
        string $status = 'success',
        string $level = 'info',
        string $module = 'core',
    ): ?ActivityLog {
        try {
            $user = auth()->user();
            $subjectType = null; $subjectId = null;
            if ($subject instanceof \Illuminate\Database\Eloquent\Model) {
                $subjectType = $subject->getMorphClass();
                $subjectId = $subject->getKey();
            } elseif (is_array($subject) && isset($subject['type'])) {
                $subjectType = $subject['type'];
                $subjectId = $subject['id'] ?? null;
            }
            $request = request();
            $row = [
                'channel' => $channel instanceof LogChannel ? $channel->value : $channel,
                'level' => $level,
                'module' => $module,
                'status' => in_array($status, ['success', 'failed', 'denied'], true) ? $status : 'success',
                'actor_user_id' => $user?->id,
                'actor_role' => $user ? ($user->primaryRoleSlug() ?? 'system') : 'system',
                'message' => $this->sanitizer->sanitizeMessage($message ?? $action),
                'context' => $context !== null ? $this->sanitizer->sanitize($context) : null,
                'user_id' => $user?->id,
                'action' => $action,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'description' => mb_substr((string) ($message ?? $action), 0, 2000),
                'ip_address' => $request?->ip(),
                'user_agent' => $request ? mb_substr((string) $request->userAgent(), 0, 500) : null,
                'correlation_id' => $request?->attributes->get('correlation_id'),
            ];
            return ActivityLog::create($row);
        } catch (\Throwable $e) {
            try {
                Log::warning('activity_log_fallback', ['action' => $action, 'message' => $message, 'error' => $e->getMessage()]);
            } catch (\Throwable $ignored) {
            }
            return null;
        }
    }
}
