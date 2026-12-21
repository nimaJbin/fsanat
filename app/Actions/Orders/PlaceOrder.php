<?php

namespace App\Actions\Orders;

use App\Data\PaymentInitiation;
use App\Enums\ApprovalStatus;
use App\Enums\InventoryMovementType;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Services\Cart\Cart;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PlaceOrder
{
    public function __construct(
        private readonly Cart $cart,
        private readonly PaymentGatewayManager $gateways,
    ) {}

    /** @return array{order: Order, initiation: PaymentInitiation} */
    public function __invoke(array $data, User $customer): array
    {
        return DB::transaction(function () use ($data, $customer): array {
            $items = $this->cart->items();
            if ($items === []) {
                throw ValidationException::withMessages(['cart' => 'سبد خرید خالی است.']);
            }

            $orderItems = [];
            $itemsTotal = 0;
            $requiresApproval = false;

            foreach ($items as $item) {
                $product = $item['product'];
                $inventory = Inventory::query()->where('product_id', $product->id)->lockForUpdate()->first();
                $available = max(0, ($inventory?->quantity_on_hand ?? 0) - ($inventory?->quantity_reserved ?? 0));

                if ($item['quantity'] > $available) {
                    throw ValidationException::withMessages([
                        'cart' => "موجودی «{$product->name}» کافی نیست.",
                    ]);
                }
                if ($product->price_rial === null) {
                    throw ValidationException::withMessages([
                        'cart' => "قیمت «{$product->name}» تعیین نشده است.",
                    ]);
                }

                $requiresApproval = $requiresApproval || (bool) $product->requires_approval;
                $itemsTotal += $product->price_rial * $item['quantity'];
                $orderItems[] = [
                    'product' => $product,
                    'inventory' => $inventory,
                    'quantity' => $item['quantity'],
                ];
            }

            do {
                $number = 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
            } while (Order::query()->where('number', $number)->exists());

            $order = Order::create(array_merge($data, [
                'number' => $number,
                'user_id' => $customer->id,
                'status' => OrderStatus::Pending,
                'approval_status' => $requiresApproval ? ApprovalStatus::Pending : ApprovalStatus::NotRequired,
                'payment_status' => OrderPaymentStatus::Pending,
                'currency' => 'IRR',
                'items_total_rial' => $itemsTotal,
                'discount_total_rial' => 0,
                'shipping_total_rial' => 0,
                'grand_total_rial' => $itemsTotal,
                'submitted_at' => now(),
            ]));

            foreach ($orderItems as $orderItem) {
                $product = $orderItem['product'];
                $inventory = $orderItem['inventory'];
                $quantity = $orderItem['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku ?? '',
                    'unit_price_rial' => $product->price_rial,
                    'unit_base_cost_rial' => $inventory?->base_cost_rial,
                    'quantity' => $quantity,
                    'line_total_rial' => $product->price_rial * $quantity,
                ]);

                $inventory->decrement('quantity_on_hand', $quantity);
                $inventory->increment('version');
                $inventory->movements()->create([
                    'actor_id' => $customer->id,
                    'type' => InventoryMovementType::Sale->value,
                    'quantity_delta' => -$quantity,
                    'quantity_after' => $inventory->fresh()->quantity_on_hand,
                    'reference_type' => Order::class,
                    'reference_id' => $order->id,
                    'reason' => 'فروش و ثبت سفارش',
                ]);
            }

            $initiation = $this->gateways->default()->initiate($order);
            $this->cart->clear();

            return ['order' => $order, 'initiation' => $initiation];
        });
    }
}
