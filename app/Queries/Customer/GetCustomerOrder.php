<?php

namespace App\Queries\Customer;

use App\Models\Order;

class GetCustomerOrder
{
    public function __invoke(int $orderId, int $userId): Order
    {
        return Order::query()
            ->whereKey($orderId)
            ->where('user_id', $userId)
            ->with(['items', 'payments', 'shipments'])
            ->firstOrFail();
    }
}
