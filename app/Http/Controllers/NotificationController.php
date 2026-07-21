<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * SUBO HOTEL - lets a signed-in guest browse their notifications (booking
 * received, accepted, rejected, etc.) and read the reason an admin left
 * when reviewing their booking application.
 */
class NotificationController extends Controller
{
    /**
     * GET /notifications
     * The authenticated guest's notifications, newest first.
     */
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()->paginate(10);

        return view('notifications.index', [
            'notifications' => $notifications,
            'unreadCount' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    /**
     * PATCH /notifications/{id}/read
     * Mark a single notification as read, then send the guest back to
     * whatever page they were on (or the notifications list).
     */
    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return back();
    }

    /**
     * PATCH /notifications/read-all
     * Mark every notification for the guest as read.
     */
    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
