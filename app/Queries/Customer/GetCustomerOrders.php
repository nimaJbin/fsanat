<?php

namespace App\Queries\Customer;

use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetCustomerOrders
{
    public function __invoke(User $user): LengthAwarePaginator
    {
        return Order::query()
            ->where('user_id', $user->id)
            ->withCount('items')
            ->latest()
            ->paginate(10);
    }
}
