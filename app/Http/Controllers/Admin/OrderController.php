<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Orders\UpdateOrder;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderRequest;
use App\Models\Order;
use App\Queries\Admin\GetOrder;
use App\Queries\Admin\GetOrders;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function index(GetOrders $getOrders): View
    {
        $this->authorize('viewAny', Order::class);

        return view('admin.orders.index', ['orders' => $getOrders()]);
    }

    public function show(int $order, GetOrder $getOrder): View
    {
        $model = $getOrder($order);
        $this->authorize('view', $model);

        return view('admin.orders.show', ['order' => $model]);
    }

    public function update(UpdateOrderRequest $request, int $order, UpdateOrder $updateOrder, GetOrder $getOrder): RedirectResponse
    {
        $model = $getOrder($order);
        $this->authorize('update', $model);
        $updated = $updateOrder($request->validated(), $model);

        return to_route('admin.orders.show', $updated)->with('success', 'وضعیت سفارش بهروزرسانی شد.');
    }
}
