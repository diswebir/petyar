<?php
namespace App\Services;
use App\Models\ActivityLog;
use App\Modules\Monitoring\Enums\LogChannel;
use App\Modules\Monitoring\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Model;
/**
 * Legacy facade kept for the 30+ existing call sites; now delegates to the
 * channel-aware ActivityLogger while preserving the old columns/behavior.
 */
class AuditService
{
    public static function log(string $action, ?Model $subject = null, ?string $description = null): void
    {
        try {
            $status = 'success';
            if (str_contains($action, 'failed')) $status = 'failed';
            if (str_contains($action, 'locked') || str_contains($action, 'denied')) $status = 'denied';

            $channel = match (true) {
                str_starts_with($action, 'auth.') => LogChannel::Auth,
                str_starts_with($action, 'appointment.') => LogChannel::Booking,
                str_starts_with($action, 'backup.') => LogChannel::Backup,
                str_starts_with($action, 'file.') => LogChannel::System,
                default => LogChannel::Activity,
            };
            $module = explode('.', $action)[0] ?: 'core';

            app(ActivityLogger::class)->log($channel, $action, $description ?? $action, $subject, null, $status, 'info', $module);
        } catch (\Throwable $e) {
            try {
                ActivityLog::create([
                    'user_id' => auth()->id(),
                    'action' => $action,
                    'subject_type' => $subject?->getMorphClass(),
                    'subject_id' => $subject?->getKey(),
                    'description' => $description,
                    'ip_address' => request()?->ip(),
                    'user_agent' => request()?->userAgent() ? substr((string) request()->userAgent(), 0, 500) : null,
                ]);
            } catch (\Throwable $ignored) {
                /* auditing must never break the request */
            }
        }
    }
}
