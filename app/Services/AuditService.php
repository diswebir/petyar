<?php
namespace App\Services;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
class AuditService
{
    public static function log(string $action, ?Model $subject = null, ?string $description = null): void
    {
        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'subject_type' => $subject ? $subject->getMorphClass() : null,
                'subject_id' => $subject?->getKey(),
                'description' => $description,
                'ip_address' => request()?->ip(),
                'user_agent' => request()?->userAgent() ? substr((string) request()->userAgent(), 0, 500) : null,
            ]);
        } catch (\Throwable $e) { /* auditing must never break the request */ }
    }
}
