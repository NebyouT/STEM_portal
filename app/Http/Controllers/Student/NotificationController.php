<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->paginate(20);

        return view('student.notifications.index', compact('notifications'));
    }

    public function markRead(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }
        $notification->markRead();
        return $notification->link ? redirect($notification->link) : back();
    }

    public function markAllRead()
    {
        Notification::where('user_id', auth()->id())
            ->unread()
            ->update(['read' => true, 'read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
