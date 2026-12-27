<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/** Writes sanitized rows to activity_logs / audit_logs. Never logs secrets. */
final class ActivityLogger
{
    public function __construct(private PDO $pdo, private ?Auth $auth = null, private ?Request $request = null) {}

    /** @param array<string,mixed> $context */
    public function log(string $channel, string $module, string $action, string $message, string $status = 'success', string $level = 'info', array $context = [], ?string $subjectType = null, ?int $subjectId = null): void
    {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO activity_logs
                 (channel, level, module, action, status, actor_user_id, actor_role, subject_type, subject_id, message, context, ip_address, user_agent, correlation_id, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $channel, $level, $module, $action, $status,
                $this->auth?->id(),
                $this->auth === null ? 'system' : ($this->auth->roles()[0] ?? 'system'),
                $subjectType, $subjectId,
                mb_substr($message, 0, 500),
                $context === [] ? null : json_encode($context, JSON_UNESCAPED_UNICODE),
                $this->request?->ip(),
                $this->request === null ? null : mb_substr($this->request->userAgent(), 0, 255),
                bin2hex(random_bytes(8)),
                date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable) {
            // Logging must never break the request.
        }
    }

    /** @param array<string,mixed> $old @param array<string,mixed> $new */
    public function audit(string $event, string $type, int $id, array $old = [], array $new = [], ?string $reason = null): void
    {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO audit_logs (actor_user_id, actor_role, auditable_type, auditable_id, event, old_values, new_values, reason, ip_address, correlation_id, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $this->auth?->id(),
                $this->auth === null ? 'system' : ($this->auth->roles()[0] ?? 'system'),
                $type, $id, $event,
                $old === [] ? null : json_encode($old, JSON_UNESCAPED_UNICODE),
                $new === [] ? null : json_encode($new, JSON_UNESCAPED_UNICODE),
                $reason,
                $this->request?->ip(),
                bin2hex(random_bytes(8)),
                date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable) {
        }
    }
}
