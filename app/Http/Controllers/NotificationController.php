<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\NotificationService;

final class NotificationController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = (int) $this->app->auth()->id();
        $service = new NotificationService($this->app->db());

        return $this->view('shared/notifications', [
            'notifications' => $service->recent($userId, 100),
            'unread' => $service->unreadCount($userId),
        ]);
    }

    public function read(Request $request, string $id): Response
    {
        $userId = (int) $this->app->auth()->id();
        $service = new NotificationService($this->app->db());
        $notification = $this->app->db()->first(
            'SELECT * FROM notifications WHERE id = ? AND user_id = ?',
            [(int) $id, $userId]
        );

        if ($notification === null) {
            $this->notFound('اعلان یافت نشد.');
        }

        $service->markRead((int) $notification['id'], $userId);

        $link = (string) ($notification['link'] ?? '');
        $target = preg_match('#^/(admin|doctor|customer)(/[A-Za-z0-9/_-]*)?$#', $link) === 1
            ? $link
            : '/notifications';

        return $this->redirect($target);
    }

    public function readAll(Request $request): Response
    {
        $updated = (new NotificationService($this->app->db()))->markAllRead((int) $this->app->auth()->id());

        return $this->redirectWithSuccess('/notifications', $updated > 0 ? 'همه اعلان‌ها خوانده شد.' : 'اعلان خوانده‌نشده‌ای وجود ندارد.');
    }
}
