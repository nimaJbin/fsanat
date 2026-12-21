<?php

namespace App\Listeners;

use App\Enums\ApprovalStatus;
use App\Events\OrderApprovalChanged;
use App\Events\PaymentConfirmed;
use App\Events\ShipmentChanged;
use App\Models\AppNotification;
use BackedEnum;

class RecordAppNotification
{
    public function handle(OrderApprovalChanged|PaymentConfirmed|ShipmentChanged $event): void
    {
        $order = $event->order;

        if ($order->user_id === null) {
            return;
        }

        [$type, $message, $payload] = match (true) {
            $event instanceof OrderApprovalChanged => $this->approvalData($event),
            $event instanceof PaymentConfirmed => [
                'payment_confirmed',
                "پرداخت سفارش {$order->number} تأیید شد.",
                ['order_id' => $order->id, 'order_number' => $order->number],
            ],
            $event instanceof ShipmentChanged => [
                'shipment_changed',
                "وضعیت ارسال سفارش {$order->number} بهروزرسانی شد.",
                [
                    'order_id' => $order->id,
                    'order_number' => $order->number,
                    'shipment_id' => $event->shipment->id,
                    'status' => $event->shipment->status instanceof BackedEnum
                        ? $event->shipment->status->value
                        : (string) $event->shipment->status,
                ],
            ],
        };

        AppNotification::create([
            'user_id' => $order->user_id,
            'type' => $type,
            'message' => $message,
            'payload' => $payload,
        ]);
    }

    /** @return array{0: string, 1: string, 2: array<string, mixed>} */
    private function approvalData(OrderApprovalChanged $event): array
    {
        $approved = $event->decision === ApprovalStatus::Approved;
        $number = $event->order->number;

        return [
            $approved ? 'order_approved' : 'order_rejected',
            $approved ? "سفارش {$number} تأیید شد." : "سفارش {$number} رد شد.",
            [
                'order_id' => $event->order->id,
                'order_number' => $number,
                'decision' => $event->decision->value,
            ],
        ];
    }
}
