<?php

namespace Tests\Feature\Mvp;

use App\Actions\Approval\DecideApproval;
use App\Actions\Audit\RecordAudit;
use App\Actions\Freeze\ToggleProductFreeze;
use App\Actions\Notifications\MarkNotificationRead;
use App\Enums\ApprovalStatus;
use App\Enums\InventoryMovementType;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Enums\UserRole;
use App\Events\PaymentConfirmed;
use App\Events\ShipmentChanged;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Queries\Admin\GetApprovals;
use App\Queries\Admin\GetAuditLogs;
use App\Queries\Admin\GetNotifications;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use LogicException;
use Tests\TestCase;

class ApprovalFreezeAuditNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_approving_an_order_records_decision_audit_and_customer_notification(): void
    {
        [$owner, $customer, $product] = $this->fixture();
        $order = $this->makeOrder($customer, $product);

        $updated = app(DecideApproval::class)(ApprovalStatus::Approved, $order, $owner);

        $this->assertSame(ApprovalStatus::Approved, $updated->approval_status);
        $this->assertSame(OrderStatus::Pending, $updated->status);
        $this->assertNull($updated->cancelled_at);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $owner->id,
            'action' => 'order.approved',
            'subject_type' => Order::class,
            'subject_id' => $order->id,
        ]);
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $customer->id,
            'type' => 'order_approved',
        ]);
    }

    public function test_rejecting_an_order_cancels_it_and_restores_inventory_with_a_return_movement(): void
    {
        [$owner, $customer, $product] = $this->fixture();
        $inventory = $product->inventory()->create(['quantity_on_hand' => 6, 'reorder_point' => 1]);
        $order = $this->makeOrder($customer, $product, 2);

        $updated = app(DecideApproval::class)(ApprovalStatus::Rejected, $order, $owner);

        $this->assertSame(ApprovalStatus::Rejected, $updated->approval_status);
        $this->assertSame(OrderStatus::Canceled, $updated->status);
        $this->assertNotNull($updated->cancelled_at);
        $this->assertSame(8, $inventory->fresh()->quantity_on_hand);
        $this->assertDatabaseHas('inventory_movements', [
            'inventory_id' => $inventory->id,
            'type' => InventoryMovementType::Return->value,
            'quantity_delta' => 2,
            'reference_type' => Order::class,
            'reference_id' => $order->id,
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'order.rejected']);
        $this->assertDatabaseHas('app_notifications', ['type' => 'order_rejected']);
    }

    public function test_terminal_decisions_are_guarded(): void
    {
        [$owner, $customer, $product] = $this->fixture();

        $alreadyDecided = $this->makeOrder($customer, $product, 1, ApprovalStatus::Approved);
        try {
            app(DecideApproval::class)(ApprovalStatus::Rejected, $alreadyDecided, $owner);
            $this->fail('A decided order must not be re-decided.');
        } catch (ValidationException) {
            $this->assertSame(ApprovalStatus::Approved, $alreadyDecided->fresh()->approval_status);
        }

        $terminal = $this->makeOrder($customer, $product, 1, ApprovalStatus::Pending, OrderStatus::Completed);
        $this->expectException(ValidationException::class);
        app(DecideApproval::class)(ApprovalStatus::Approved, $terminal, $owner);
    }

    public function test_non_decision_approval_status_is_rejected(): void
    {
        [, $customer, $product] = $this->fixture();
        $order = $this->makeOrder($customer, $product, 1, ApprovalStatus::NotRequired);

        $this->expectException(ValidationException::class);
        app(DecideApproval::class)(ApprovalStatus::NotRequired, $order);
    }

    public function test_product_freeze_toggles_between_active_and_frozen_and_is_audited(): void
    {
        [$owner] = $this->fixture();
        $product = $this->makeProduct('FREEZE-1');

        $frozen = app(ToggleProductFreeze::class)($product, $owner);
        $this->assertSame(ProductStatus::Frozen, $frozen->status);

        $active = app(ToggleProductFreeze::class)($product->refresh(), $owner);
        $this->assertSame(ProductStatus::Active, $active->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'product.frozen',
            'subject_type' => Product::class,
            'subject_id' => $product->id,
            'actor_id' => $owner->id,
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'product.unfrozen']);
    }

    public function test_freezing_a_draft_product_is_rejected(): void
    {
        [, , $product] = $this->fixture();
        $product->status = ProductStatus::Draft;
        $product->save();

        $this->expectException(ValidationException::class);
        app(ToggleProductFreeze::class)($product);
    }

    public function test_approval_queue_only_contains_pending_orders_with_expected_fields(): void
    {
        [, $customer, $product] = $this->fixture();
        $pending = $this->makeOrder($customer, $product, 2);
        $this->makeOrder($customer, $product, 1, ApprovalStatus::NotRequired);

        $orders = app(GetApprovals::class)();

        $this->assertSame(1, $orders->total());
        $first = $orders->first();
        $this->assertSame($pending->number, $first->number);
        $this->assertSame($customer->name, $first->user->name);
        $this->assertSame(1, $first->items_count);
        $this->assertSame(ApprovalStatus::Pending, $first->approval_status);
        $this->assertNotNull($first->created_at);
    }

    public function test_notification_query_and_mark_read_action(): void
    {
        [$owner, $customer, $product] = $this->fixture();
        $order = $this->makeOrder($customer, $product);
        app(DecideApproval::class)(ApprovalStatus::Approved, $order, $owner);

        $notifications = app(GetNotifications::class)();
        $this->assertSame(1, $notifications->total());
        $notification = $notifications->first();
        $this->assertNull($notification->read_at);
        $this->assertSame('order_approved', $notification->type);

        app(MarkNotificationRead::class)($notification, $owner);

        $this->assertNotNull($notification->fresh()->read_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'notification.read']);
        $this->assertSame(2, app(GetAuditLogs::class)()->total());
    }

    public function test_payment_and_shipment_events_create_customer_notifications(): void
    {
        [, $customer, $product] = $this->fixture();
        $order = $this->makeOrder($customer, $product);
        $shipment = $order->shipments()->create(['status' => 'shipped', 'carrier' => 'پست']);

        PaymentConfirmed::dispatch($order);
        ShipmentChanged::dispatch($order, $shipment);

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $customer->id,
            'type' => 'payment_confirmed',
        ]);
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $customer->id,
            'type' => 'shipment_changed',
        ]);
    }

    public function test_audit_logs_are_append_only(): void
    {
        app(RecordAudit::class)('test.action', Order::class, 1, ['foo' => 'bar']);

        $log = AuditLog::firstOrFail();
        $log->action = 'test.changed';

        $this->expectException(LogicException::class);
        $log->save();
    }

    /** @return array{0: User, 1: User, 2: Product} */
    private function fixture(): array
    {
        $owner = User::factory()->create(['role' => UserRole::Owner]);
        $customer = User::factory()->create(['role' => UserRole::Customer]);

        return [$owner, $customer, $this->makeProduct('MVP-1')];
    }

    private function makeProduct(string $sku): Product
    {
        return Product::create([
            'name' => 'محصول '.$sku,
            'slug' => 'mvp-'.strtolower($sku),
            'sku' => $sku,
            'price_rial' => 1_000_000,
            'status' => ProductStatus::Active,
            'requires_approval' => true,
            'published_at' => now(),
        ]);
    }

    private function makeOrder(
        User $customer,
        Product $product,
        int $quantity = 1,
        ApprovalStatus $approval = ApprovalStatus::Pending,
        OrderStatus $status = OrderStatus::Pending,
    ): Order {
        $total = $product->price_rial * $quantity;
        $order = Order::create([
            'number' => 'ORD-MVP-'.Str::upper(Str::random(8)),
            'user_id' => $customer->id,
            'status' => $status,
            'approval_status' => $approval,
            'payment_status' => OrderPaymentStatus::Pending,
            'currency' => 'IRR',
            'items_total_rial' => $total,
            'discount_total_rial' => 0,
            'shipping_total_rial' => 0,
            'grand_total_rial' => $total,
            'customer_name' => $customer->name,
            'customer_phone' => '09123456789',
            'shipping_province' => 'تهران',
            'shipping_city' => 'تهران',
            'shipping_address' => 'نشانی نمونه',
            'shipping_postal_code' => '1234567890',
            'submitted_at' => now(),
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'unit_price_rial' => $product->price_rial,
            'unit_base_cost_rial' => 500_000,
            'quantity' => $quantity,
            'line_total_rial' => $total,
        ]);

        return $order;
    }
}
