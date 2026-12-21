<?php

namespace Tests\Feature\Mvp;

use App\Actions\Finance\AdjustWallet;
use App\Actions\Shipping\CreateShipment;
use App\Actions\Shipping\UpdateShipment;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Queries\Admin\GetReports;
use App\Queries\Admin\GetWallets;
use App\Queries\Customer\GetCustomerWallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class WalletReportShippingTest extends TestCase
{
    use RefreshDatabase;

    public function test_adjust_wallet_appends_only_valid_transactions_and_rejects_overdraft(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $actor = User::factory()->create(['role' => UserRole::Owner]);

        $credit = app(AdjustWallet::class)([
            'direction' => 'credit',
            'amount_rial' => 10_000,
            'note' => 'شارژ دستی',
        ], $customer, $actor);

        $this->assertSame('credit', $credit->direction);
        $this->assertSame(10_000, $credit->amount_rial);
        $this->assertSame(10_000, $credit->balance_after_rial);
        $this->assertSame($actor->id, $credit->actor_id);
        $this->assertNull($credit->updated_at);

        $debit = app(AdjustWallet::class)([
            'direction' => 'debit',
            'amount_rial' => 4_000,
        ], $customer, $actor);

        $this->assertSame(6_000, $debit->balance_after_rial);
        $this->assertSame(6_000, WalletTransaction::balanceFor($customer->id));
        $this->assertSame(2, WalletTransaction::count());

        try {
            app(AdjustWallet::class)([
                'direction' => 'debit',
                'amount_rial' => 6_001,
            ], $customer, $actor);
            $this->fail('Debit beyond balance must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('amount_rial', $exception->errors());
        }

        $this->assertSame(2, WalletTransaction::count());
        $this->assertSame(6_000, WalletTransaction::balanceFor($customer->id));

        if (class_exists(\App\Actions\Audit\RecordAudit::class)) {
            $this->assertSame(2, \App\Models\AuditLog::query()
                ->where('subject_type', User::class)
                ->where('subject_id', $customer->id)
                ->count());
        }
    }

    public function test_wallet_queries_return_computed_balances_and_history(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $other = User::factory()->create(['role' => UserRole::Customer]);
        $adjust = app(AdjustWallet::class);

        $adjust(['direction' => 'credit', 'amount_rial' => 20_000], $customer);
        $adjust(['direction' => 'debit', 'amount_rial' => 5_000], $customer);
        $adjust(['direction' => 'credit', 'amount_rial' => 7_000], $other);

        $users = app(GetWallets::class)();
        $balances = [];
        foreach ($users as $user) {
            $balances[$user->id] = (int) $user->wallet_balance_rial;
        }
        $this->assertSame(15_000, $balances[$customer->id]);
        $this->assertSame(7_000, $balances[$other->id]);

        $result = app(GetCustomerWallet::class)($customer);
        $this->assertSame(15_000, $result['balance']);
        $this->assertSame(2, $result['transactions']->total());
        $this->assertSame(['debit', 'credit'], $result['transactions']->pluck('direction')->all());
        $this->assertSame([15_000, 20_000], $result['transactions']->pluck('balance_after_rial')->all());
    }

    public function test_reports_use_real_paid_order_data(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $product = Product::create([
            'name' => 'دریل صنعتی',
            'slug' => 'report-drill',
            'sku' => 'REPORT-1',
            'price_rial' => 50_000,
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ]);
        $product->inventory()->create([
            'quantity_on_hand' => 2,
            'reorder_point' => 5,
            'base_cost_rial' => 25_000,
        ]);

        $paid = $this->order($customer, 'RPT-1', 250_000);
        $paid->items()->create($this->item($product, 3, 30_000, 150_000));
        $paid->items()->create($this->item($product, 2, 20_000, 100_000));

        $unpaid = $this->order($customer, 'RPT-2', 999_999, OrderPaymentStatus::Unpaid);
        $unpaid->items()->create($this->item($product, 1, 77_777, 999_999));

        $report = app(GetReports::class)();

        $this->assertSame([
            'orders_total',
            'paid_orders',
            'revenue_rial',
            'base_cost_rial',
            'gross_profit_rial',
            'low_stock_count',
            'top_products',
        ], array_keys($report));
        $this->assertSame(2, $report['orders_total']);
        $this->assertSame(1, $report['paid_orders']);
        $this->assertSame(250_000, $report['revenue_rial']);
        $this->assertSame(50_000, $report['base_cost_rial']);
        $this->assertSame(200_000, $report['gross_profit_rial']);
        $this->assertSame(1, $report['low_stock_count']);
        $this->assertSame([[
            'name' => 'دریل صنعتی',
            'quantity' => 5,
            'revenue_rial' => 250_000,
        ]], $report['top_products']);
    }

    public function test_shipment_creation_and_transitions_are_guarded(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $order = $this->order($customer, 'SHP-1', 120_000, OrderPaymentStatus::Paid, OrderStatus::Processing);

        $shipment = app(CreateShipment::class)([
            'carrier' => 'پست پیشتاز',
            'tracking_number' => 'TRACK-1',
        ], $order);

        $this->assertSame($order->id, $shipment->order_id);
        $this->assertSame(ShipmentStatus::Pending, $shipment->status);
        $this->assertSame('TRACK-1', $shipment->tracking_number);
        $this->assertSame(1, $order->shipments()->count());

        try {
            app(CreateShipment::class)(['carrier' => 'دیگر'], $order);
            $this->fail('Duplicate shipment must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('order', $exception->errors());
        }

        try {
            app(UpdateShipment::class)(['status' => ShipmentStatus::Delivered->value], $shipment);
            $this->fail('Illegal pending -> delivered transition must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('status', $exception->errors());
        }

        $shipped = app(UpdateShipment::class)(['status' => ShipmentStatus::Shipped->value], $shipment);
        $this->assertSame(ShipmentStatus::Shipped, $shipped->status);
        $this->assertNotNull($shipped->shipped_at);

        $delivered = app(UpdateShipment::class)(['status' => ShipmentStatus::Delivered->value], $shipped);
        $this->assertSame(ShipmentStatus::Delivered, $delivered->status);
        $this->assertNotNull($delivered->delivered_at);

        try {
            app(UpdateShipment::class)(['status' => ShipmentStatus::Shipped->value], $delivered);
            $this->fail('Terminal shipment must not change state.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('status', $exception->errors());
        }

        $this->assertSame(1, Shipment::count());
    }

    /** @return array<string, mixed> */
    private function item(Product $product, int $quantity, int $unitCost, int $lineTotal): array
    {
        return [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'unit_price_rial' => 50_000,
            'unit_base_cost_rial' => $unitCost,
            'quantity' => $quantity,
            'line_total_rial' => $lineTotal,
        ];
    }

    private function order(
        User $customer,
        string $number,
        int $grandTotal,
        OrderPaymentStatus $paymentStatus = OrderPaymentStatus::Paid,
        OrderStatus $status = OrderStatus::Processing
    ): Order {
        return Order::create([
            'number' => $number,
            'user_id' => $customer->id,
            'status' => $status->value,
            'payment_status' => $paymentStatus->value,
            'items_total_rial' => $grandTotal,
            'grand_total_rial' => $grandTotal,
            'customer_name' => 'مشتری نمونه',
            'customer_phone' => '09123456789',
            'shipping_province' => 'تهران',
            'shipping_city' => 'تهران',
            'shipping_address' => 'نشانی نمونه',
            'shipping_postal_code' => '1234567890',
        ]);
    }
}
