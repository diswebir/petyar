<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

/**
 * Writes user-facing activity logs (never stores secrets or medical text).
 */
final class ActivityLogger
{
    public function __construct(private Database $db)
    {
    }

    public function log(
        ?int $userId,
        string $channel,
        string $action,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $description = null,
        ?string $ip = null
    ): void {
        $this->db->insert('activity_logs', [
            'user_id' => $userId,
            'channel' => $channel,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description === null ? null : mb_substr($description, 0, 250),
            'ip_address' => $ip,
            'created_at' => gmdate('Y-m-d H:i:s'),
        ]);
    }
}
