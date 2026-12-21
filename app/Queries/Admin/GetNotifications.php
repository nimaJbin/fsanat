<?php

namespace App\Queries\Admin;

use App\Models\AppNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetNotifications
{
    public function __invoke(): LengthAwarePaginator
    {
        return AppNotification::query()
            ->with('user:id,name')
            ->latest()
            ->paginate(20);
    }
}
