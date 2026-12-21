<?php

namespace App\Queries\Admin;

use App\Enums\ApprovalStatus;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetApprovals
{
    public function __invoke(): LengthAwarePaginator
    {
        return Order::query()
            ->with('user:id,name')
            ->withCount('items')
            ->where('approval_status', ApprovalStatus::Pending)
            ->latest()
            ->paginate(20);
    }
}
