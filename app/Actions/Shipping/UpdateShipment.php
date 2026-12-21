<?php

namespace App\Actions\Shipping;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use Illuminate\Validation\ValidationException;

class UpdateShipment
{
    public function __construct(private DispatchShipmentChanged $dispatch) {}

    public function __invoke(array $data, Shipment $shipment): Shipment
    {
        $next = ShipmentStatus::from($data['status']);
        $current = $shipment->status;

        if (in_array($current, [ShipmentStatus::Delivered, ShipmentStatus::Canceled], true)) {
            throw ValidationException::withMessages([
                'status' => 'ارسال نهایی شده و قابل تغییر نیست.',
            ]);
        }

        $allowed = match ($current) {
            ShipmentStatus::Pending => [ShipmentStatus::Shipped, ShipmentStatus::Canceled],
            ShipmentStatus::Shipped => [ShipmentStatus::Delivered, ShipmentStatus::Canceled],
            default => [],
        };

        if (! in_array($next, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => 'انتقال وضعیت ارسال مجاز نیست.',
            ]);
        }

        $previous = $current;
        $shipment->status = $next;

        if ($next === ShipmentStatus::Shipped) {
            $shipment->shipped_at = now();
        }

        if ($next === ShipmentStatus::Delivered) {
            $shipment->delivered_at = now();
        }

        $shipment->save();

        ($this->dispatch)($shipment, $previous);

        return $shipment->load('order');
    }
}
