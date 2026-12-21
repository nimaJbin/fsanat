<?php

namespace App\Actions\Approval;

use App\Actions\Audit\RecordAudit;
use App\Enums\ApprovalStatus;
use App\Enums\InventoryMovementType;
use App\Enums\OrderStatus;
use App\Events\OrderApprovalChanged;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DecideApproval
{
    private const TERMINAL_ORDER_STATUSES = [
        OrderStatus::Completed,
        OrderStatus::Canceled,
        OrderStatus::Expired,
    ];

    public function __construct(
        private readonly RecordAudit $recordAudit,
    ) {}

    public function __invoke(ApprovalStatus $decision, Order $order, ?User $actor = null): Order
    {
        if (! in_array($decision, [ApprovalStatus::Approved, ApprovalStatus::Rejected], true)) {
            throw ValidationException::withMessages([
                'decision' => 'تصمیم تأیید یا رد معتبر است.',
            ]);
        }

        return DB::transaction(function () use ($decision, $order, $actor): Order {
            if ($order->approval_status !== ApprovalStatus::Pending) {
                throw ValidationException::withMessages([
                    'decision' => 'این سفارش قبلاً بررسی شده است.',
                ]);
            }

            if (in_array($order->status, self::TERMINAL_ORDER_STATUSES, true)) {
                throw ValidationException::withMessages([
                    'decision' => 'وضعیت نهایی سفارش قابل تغییر نیست.',
                ]);
            }

            $approved = $decision === ApprovalStatus::Approved;
            $order->approval_status = $decision;

            if (! $approved) {
                $this->restoreStock($order, $actor);
                $order->status = OrderStatus::Canceled;
                $order->cancelled_at = now();
            }

            $order->save();

            ($this->recordAudit)(
                action: $approved ? 'order.approved' : 'order.rejected',
                subjectType: Order::class,
                subjectId: $order->id,
                context: [
                    'order_number' => $order->number,
                    'decision' => $decision->value,
                ],
                actor: $actor,
            );

            OrderApprovalChanged::dispatch($order, $decision, $actor);

            return $order->load(['user:id,name', 'items']);
        });
    }

    private function restoreStock(Order $order, ?User $actor): void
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
                'actor_id' => $actor?->id ?? auth()->id(),
                'type' => InventoryMovementType::Return->value,
                'quantity_delta' => $item->quantity,
                'quantity_after' => $inventory->fresh()->quantity_on_hand,
                'reference_type' => Order::class,
                'reference_id' => $order->id,
                'reason' => 'رد تأیید سفارش و بازگشت موجودی',
            ]);
        }
    }
}
