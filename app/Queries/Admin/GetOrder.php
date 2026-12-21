<?php

namespace App\Queries\Admin;

use App\Models\Order;

class GetOrder
{
    public function __invoke(int $orderId): Order
    {
        return Order::query()
            ->with(['user:id,name', 'items', 'payments', 'shipments'])
            ->findOrFail($orderId);
    }
}
