<?php
namespace App\Modules\Core\Services;
use App\Models\User;
use App\Modules\Core\Models\Notification;
use Illuminate\Support\Facades\Log;
class NotificationService
{
    public function notify(User|int $user, string $type, string $title, ?string $body = null, ?string $actionUrl = null, string $severity = 'info'): ?Notification
    {
        $userId = $user instanceof User ? $user->id : $user;
        try {
            return Notification::create([
                'user_id' => $userId, 'type' => $type, 'title' => $title,
                'body' => $body ? mb_substr($body, 0, 500) : null,
                'action_url' => $actionUrl ? mb_substr($actionUrl, 0, 255) : null,
                'severity' => in_array($severity, ['info','success','warning','danger'], true) ? $severity : 'info',
            ]);
        } catch (\Throwable $e) {
            Log::warning('notification failed', ['error' => $e->getMessage(), 'type' => $type, 'user_id' => $userId]);
            return null;
        }
    }
    public function notifyUser(User $user, string $type, string $title, ?string $body = null, ?string $actionUrl = null, string $severity = 'info'): ?Notification
    {
        return $this->notify($user, $type, $title, $body, $actionUrl, $severity);
    }
    public function markAsRead(Notification $notification, User $user): bool
    {
        if ((int) $notification->user_id !== (int) $user->id) return false;
        if ($notification->read_at === null) $notification->update(['read_at' => now()]);
        return true;
    }
    public function markAllAsRead(User $user): int
    {
        return Notification::where('user_id', $user->id)->whereNull('read_at')->update(['read_at' => now()]);
    }
    public function unreadCount(User $user): int
    {
        return Notification::where('user_id', $user->id)->whereNull('read_at')->count();
    }
}
