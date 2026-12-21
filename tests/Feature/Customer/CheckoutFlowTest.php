<?php

namespace Tests\Feature\Customer;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cart_becomes_a_pending_order_with_manual_payment_and_stock_deduction(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $customer->customerProfile()->create(['phone' => '09123456789']);
        $product = $this->product(5);

        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();
        $this->get(route('cart.index'))->assertOk()->assertSee('دریل صنعتی');

        $this->post(route('checkout.store'), $this->address())->assertRedirect(route('customer.login'));
        $this->assertSame(0, Order::count());

        $this->actingAs($customer)->post(route('checkout.store'), $this->address())
            ->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame('pending', $order->payment_status->value);
        $this->assertSame(12_000_000, $order->grand_total_rial);
        $this->assertSame($customer->id, $order->user_id);
        $this->assertCount(1, $order->items);
        $this->assertDatabaseHas('inventories', ['product_id' => $product->id, 'quantity_on_hand' => 3]);
        $this->assertDatabaseHas('inventory_movements', ['type' => 'sale', 'quantity_delta' => -2]);
        $this->assertSame(PaymentStatus::Pending, Payment::firstOrFail()->status);
        $this->assertSame('manual', Payment::firstOrFail()->provider);

        $this->get(route('cart.index'))->assertSee('سبد خرید خالی است');
        $this->get(route('customer.orders.show', $order))
            ->assertOk()
            ->assertSee($order->number)
            ->assertSee('در انتظار تأیید پرداخت');
    }

    public function test_checkout_rejects_empty_cart_and_stale_stock(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $customer->customerProfile()->create(['phone' => '09123456789']);
        $product = $this->product(2);

        $this->actingAs($customer)->post(route('checkout.store'), $this->address())
            ->assertSessionHasErrors('cart');

        $this->post(route('cart.add', $product))->assertRedirect();
        $product->inventory()->update(['quantity_on_hand' => 0]);

        $this->actingAs($customer)->post(route('checkout.store'), $this->address())
            ->assertSessionHasErrors('cart');
        $this->assertSame(0, Order::count());
        $this->assertSame(0, InventoryMovement::where('type', 'sale')->count());
    }

    public function test_checkout_requires_valid_shipping_information(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $customer->customerProfile()->create(['phone' => '09123456789']);
        $product = $this->product(3);
        $this->post(route('cart.add', $product))->assertRedirect();

        $this->actingAs($customer)->post(route('checkout.store'), ['customer_name' => 'مشتری'])
            ->assertSessionHasErrors(['customer_phone', 'shipping_province', 'shipping_city', 'shipping_address', 'shipping_postal_code']);
        $this->assertSame(0, Order::count());
    }

    private function product(int $quantity): Product
    {
        $category = Category::create(['name' => 'ابزار صنعتی', 'slug' => 'checkout-tools']);
        $product = Product::create([
            'name' => 'دریل صنعتی',
            'slug' => 'checkout-drill-'.$quantity,
            'sku' => 'CHECK-'.$quantity,
            'price_rial' => 6_000_000,
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ]);
        $product->categories()->attach($category, ['is_primary' => true]);
        $product->inventory()->create(['quantity_on_hand' => $quantity, 'reorder_point' => 1]);

        return $product;
    }

    private function address(): array
    {
        return [
            'customer_name' => 'مشتری نمونه',
            'customer_phone' => '09123456789',
            'customer_email' => 'customer@example.com',
            'shipping_province' => 'تهران',
            'shipping_city' => 'تهران',
            'shipping_address' => 'خیابان نمونه، کوچهٔ تست، شمارهٔ ۱',
            'shipping_postal_code' => '1234567890',
        ];
    }
}
