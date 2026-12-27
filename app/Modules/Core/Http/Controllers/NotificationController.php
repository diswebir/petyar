<?php
namespace App\Modules\Core\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Modules\Core\Models\Notification;
use App\Modules\Core\Services\NotificationService;
use Illuminate\Http\Request;
class NotificationController extends Controller
{
    public function index(Request $request, NotificationService $service)
    {
        $notifications = Notification::where('user_id', $request->user()->id)->latest()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }
    public function markRead(Request $request, Notification $notification, NotificationService $service)
    {
        abort_unless($service->markAsRead($notification, $request->user()), 404);
        return back()->with('success', 'اعلان خوانده‌شده علامت خورد.');
    }
    public function markAllRead(Request $request, NotificationService $service)
    {
        $service->markAllAsRead($request->user());
        return back()->with('success', 'همه اعلان‌ها خوانده‌شده شدند.');
    }
}
