<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Notifications\MarkNotificationRead;
use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = AppNotification::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);

        return view('customer.notifications.index', compact('notifications'));
    }

    public function read(
        Request $request,
        AppNotification $notification,
        MarkNotificationRead $markNotificationRead,
    ): RedirectResponse {
        abort_unless($notification->user_id === $request->user()->id, 403);

        $markNotificationRead($notification, $request->user());

        return back()->with('success', 'اعلان خوانده شد.');
    }
}
