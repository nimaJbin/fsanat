<?php

namespace App\Actions\Shipping;

use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Validation\ValidationException;

class CreateShipment
{
    public function __construct(private DispatchShipmentChanged $dispatch) {}

    public function __invoke(array $data, Order $order): Shipment
    {
        if ($order->payment_status !== OrderPaymentStatus::Paid) {
            throw ValidationException::withMessages([
                'order' => 'فقط سفارش‌های پرداخت‌شده قابل ارسال هستند.',
            ]);
        }

        if (in_array($order->status, [OrderStatus::Canceled, OrderStatus::Expired], true)) {
            throw ValidationException::withMessages([
                'order' => 'سفارش لغو یا منقضی شده و قابل ارسال نیست.',
            ]);
        }

        if ($order->shipments()->exists()) {
            throw ValidationException::withMessages([
                'order' => 'برای این سفارش قبلاً ارسالی ثبت شده است.',
            ]);
        }

        $shipment = $order->shipments()->create([
            'status' => ShipmentStatus::Pending->value,
            'carrier' => $data['carrier'] ?? null,
            'tracking_number' => $data['tracking_number'] ?? null,
        ]);

        ($this->dispatch)($shipment, null);

        return $shipment->load('order');
    }
}
