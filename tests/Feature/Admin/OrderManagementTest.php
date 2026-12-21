<?php

namespace Tests\Feature\Admin;

use App\Actions\Orders\PlaceOrder;
use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_review_confirm_payment_and_complete_an_order(): void
    {
        [$owner, $customer, $product, $order] = $this->placedOrder();

        $this->actingAs($owner)->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->number);
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee($product->name);

        $this->put(route('admin.orders.update', $order), [
            'status' => OrderStatus::Processing->value,
            'payment_status' => 'paid',
        ])->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertSame(OrderStatus::Processing, $order->status);
        $this->assertSame('paid', $order->payment_status->value);
        $this->assertNotNull($order->payments()->first()->paid_at);

        $this->put(route('admin.orders.update', $order), ['status' => OrderStatus::Completed->value])
            ->assertRedirect();
        $order->refresh();
        $this->assertSame(OrderStatus::Completed, $order->status);
        $this->assertNotNull($order->completed_at);

        $this->put(route('admin.orders.update', $order), ['status' => OrderStatus::Canceled->value])
            ->assertSessionHasErrors('status');
    }

    public function test_canceling_an_order_restores_inventory(): void
    {
        [$owner, $customer, $product, $order] = $this->placedOrder();

        $this->assertSame(8, $product->inventory()->first()->quantity_on_hand);

        $this->actingAs($owner)->put(route('admin.orders.update', $order), [
            'status' => OrderStatus::Canceled->value,
        ])->assertRedirect();

        $order->refresh();
        $this->assertSame(OrderStatus::Canceled, $order->status);
        $this->assertNotNull($order->cancelled_at);
        $this->assertSame(10, $product->inventory()->first()->quantity_on_hand);
        $this->assertDatabaseHas('inventory_movements', [
            'type' => 'return',
            'quantity_delta' => 2,
            'reference_id' => $order->id,
        ]);
    }

    public function test_customers_cannot_access_admin_orders(): void
    {
        [$owner, $customer, $product, $order] = $this->placedOrder();

        $this->actingAs($customer)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.orders.show', $order))->assertForbidden();
    }

    /** @return array{0: User, 1: User, 2: Product, 3: Order} */
    private function placedOrder(): array
    {
        $owner = User::factory()->create(['role' => UserRole::Owner]);
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $category = Category::create(['name' => 'ابزار صنعتی', 'slug' => 'order-tools']);
        $product = Product::create([
            'name' => 'دریل صنعتی',
            'slug' => 'order-drill',
            'sku' => 'ORDER-1',
            'price_rial' => 6_000_000,
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ]);
        $product->categories()->attach($category, ['is_primary' => true]);
        $product->inventory()->create(['quantity_on_hand' => 10, 'reorder_point' => 1]);

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();
        $result = app(PlaceOrder::class)([
            'customer_name' => 'مشتری نمونه',
            'customer_phone' => '09123456789',
            'shipping_province' => 'تهران',
            'shipping_city' => 'تهران',
            'shipping_address' => 'نشانی نمونه',
            'shipping_postal_code' => '1234567890',
        ], $customer);
        $this->actingAs($owner);

        return [$owner, $customer, $product, $result['order']];
    }
}
