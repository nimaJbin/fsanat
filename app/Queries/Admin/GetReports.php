<?php

namespace App\Queries\Admin;

use App\Enums\OrderPaymentStatus;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;

class GetReports
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        $paidOrders = fn ($query) => $query->where('payment_status', OrderPaymentStatus::Paid->value);

        $ordersTotal = (int) Order::query()->count();
        $paidOrdersCount = (int) Order::query()->where($paidOrders)->count();
        $revenue = (int) Order::query()->where($paidOrders)->sum('grand_total_rial');

        $baseCost = (int) OrderItem::query()
            ->whereHas('order', $paidOrders)
            ->sum('unit_base_cost_rial');

        $lowStockCount = (int) Inventory::query()
            ->whereColumn('quantity_on_hand', '<=', 'reorder_point')
            ->count();

        $topProducts = OrderItem::query()
            ->whereHas('order', $paidOrders)
            ->selectRaw('product_name AS name, SUM(quantity) AS quantity, SUM(line_total_rial) AS revenue_rial')
            ->groupBy('product_name')
            ->orderByDesc('quantity')
            ->limit(5)
            ->get()
            ->map(fn ($row): array => [
                'name' => (string) $row->name,
                'quantity' => (int) $row->quantity,
                'revenue_rial' => (int) $row->revenue_rial,
            ])
            ->all();

        return [
            'orders_total' => $ordersTotal,
            'paid_orders' => $paidOrdersCount,
            'revenue_rial' => $revenue,
            'base_cost_rial' => $baseCost,
            'gross_profit_rial' => $revenue - $baseCost,
            'low_stock_count' => $lowStockCount,
            'top_products' => $topProducts,
        ];
    }
}
