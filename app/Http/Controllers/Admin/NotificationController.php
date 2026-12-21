<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Notifications\MarkNotificationRead;
use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Queries\Admin\GetNotifications;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(GetNotifications $getNotifications): View
    {
        return view('admin.notifications.index', ['notifications' => $getNotifications()]);
    }

    public function read(
        Request $request,
        AppNotification $notification,
        MarkNotificationRead $markNotificationRead,
    ): RedirectResponse {
        /** @var \App\Models\User|null $actor */
        $actor = $request->user();
        $markNotificationRead($notification, $actor);

        return back()->with('success', 'اعلان خوانده شد.');
    }
}
