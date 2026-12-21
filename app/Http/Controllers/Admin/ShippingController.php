<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Shipping\CreateShipment;
use App\Actions\Shipping\UpdateShipment;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreateShipmentRequest;
use App\Http\Requests\Admin\UpdateShipmentRequest;
use App\Models\Order;
use App\Models\Shipment;
use App\Policies\ShippingPolicy;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeStaff($request);

        return view('admin.shipments.index', ['orders' => $this->eligibleOrders()]);
    }

    public function show(Request $request, int $order): View
    {
        $this->authorizeStaff($request);

        $model = Order::with('shipments')->findOrFail($order);

        return view('admin.shipments.show', [
            'order' => $model,
            'shipment' => $model->shipments()->first(),
        ]);
    }

    public function store(
        CreateShipmentRequest $request,
        int $order,
        CreateShipment $createShipment
    ): RedirectResponse {
        $this->authorizeStaff($request);

        $model = Order::findOrFail($order);
        $createShipment($request->validated(), $model);

        return to_route('admin.shipments.index')->with('success', 'ارسال سفارش ثبت شد.');
    }

    public function update(
        UpdateShipmentRequest $request,
        int $shipment,
        UpdateShipment $updateShipment
    ): RedirectResponse {
        $model = Shipment::findOrFail($shipment);
        $this->authorizeStaff($request, fn ($actor) => app(ShippingPolicy::class)->update($actor, $model));

        $updateShipment($request->validated(), $model);

        return to_route('admin.shipments.index')->with('success', 'وضعیت ارسال بهروزرسانی شد.');
    }

    private function eligibleOrders(): LengthAwarePaginator
    {
        return Order::query()
            ->where(function ($query): void {
                $query->where('payment_status', OrderPaymentStatus::Paid->value)
                    ->orWhere('status', OrderStatus::Processing->value);
            })
            ->with('user:id,name')
            ->withCount('shipments')
            ->latest()
            ->paginate(20);
    }

    /** @param null|callable(\App\Models\User): bool $check */
    private function authorizeStaff(Request $request, ?callable $check = null): void
    {
        $actor = $request->user();

        abort_unless(
            $actor !== null && app(ShippingPolicy::class)->viewAny($actor) && ($check === null || $check($actor)),
            403
        );
    }
}
