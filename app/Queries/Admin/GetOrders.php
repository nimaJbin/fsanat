<?php

namespace App\Queries\Admin;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetOrders
{
    public function __invoke(): LengthAwarePaginator
    {
        return Order::query()
            ->with('user:id,name')
            ->withCount('items')
            ->latest()
            ->paginate(20);
    }
}
