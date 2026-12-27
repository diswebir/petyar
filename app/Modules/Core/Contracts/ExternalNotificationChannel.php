<?php
namespace App\Modules\Core\Contracts;
use App\Modules\Core\Models\Notification;
/** Future SMS/email/telegram channels implement this without touching domain services. */
interface ExternalNotificationChannel
{
    public function send(Notification $notification): void;
}
