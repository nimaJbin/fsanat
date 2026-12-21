<?php

namespace App\Actions\Orders;

use App\Enums\InventoryMovementType;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateOrder
{
    public function __invoke(array $data, Order $order): Order
    {
        return DB::transaction(function () use ($data, $order): Order {
            $next = OrderStatus::from($data['status']);
            $allowed = match ($order->status) {
                OrderStatus::Pending => [OrderStatus::Processing, OrderStatus::Canceled],
                OrderStatus::Processing => [OrderStatus::Completed, OrderStatus::Canceled],
                default => [],
            };

            if (! in_array($next, $allowed, true)) {
                throw ValidationException::withMessages([
                    'status' => 'انتقال وضعیت سفارش مجاز نیست.',
                ]);
            }

            if ($next === OrderStatus::Canceled) {
                $this->restoreStock($order);
                $order->cancelled_at = now();
            }

            if ($next === OrderStatus::Completed) {
                $order->completed_at = now();
            }

            if (($data['payment_status'] ?? null) === OrderPaymentStatus::Paid->value) {
                $this->confirmPayment($order);
            }

            $order->status = $next;
            $order->save();

            return $order->load(['user:id,name', 'items', 'payments']);
        });
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $inventory = $item->product?->inventory;
            if (! $inventory) {
                continue;
            }

            $inventory->increment('quantity_on_hand', $item->quantity);
            $inventory->increment('version');
            $inventory->movements()->create([
                'actor_id' => auth()->id(),
                'type' => InventoryMovementType::Return->value,
                'quantity_delta' => $item->quantity,
                'quantity_after' => $inventory->fresh()->quantity_on_hand,
                'reference_type' => Order::class,
                'reference_id' => $order->id,
                'reason' => 'لغو سفارش و بازگشت موجودی',
            ]);
        }
    }

    private function confirmPayment(Order $order): void
    {
        if ($order->payment_status === OrderPaymentStatus::Paid) {
            return;
        }

        $order->payment_status = OrderPaymentStatus::Paid;
        Payment::query()
            ->where('order_id', $order->id)
            ->where('status', 'pending')
            ->update(['status' => 'paid', 'paid_at' => now()]);
    }
}
