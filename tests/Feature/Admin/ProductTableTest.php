<?php

namespace Tests\Feature\Admin;

use App\Enums\ProductStatus;
use App\Enums\UserRole;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProductTableTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => UserRole::Owner]);
    }

    private function product(string $name, array $attributes = [], int $onHand = 0, int $reserved = 0): Product
    {
        $product = Product::create(array_merge([
            'sku' => 'SKU-'.Str::upper(Str::random(8)),
            'name' => $name,
            'slug' => 'product-'.Str::lower(Str::random(10)),
            'description' => 'توضیح تست',
            'price_rial' => 100_000,
            'status' => ProductStatus::Active,
        ], $attributes));

        Inventory::create([
            'product_id' => $product->id,
            'quantity_on_hand' => $onHand,
            'quantity_reserved' => $reserved,
        ]);

        return $product;
    }

    public function test_admin_products_table_renders_shared_table_features(): void
    {
        $this->product('دریل صنعتی');

        $response = $this->actingAs($this->admin())->get(route('admin.products.index'));

        $response->assertOk()
            ->assertSee('دریل صنعتی')
            ->assertSee('جستجو')
            ->assertSee('همه وضعیت‌ها')
            ->assertSee('ستون‌ها')
            ->assertSee('مرتب‌سازی بر اساس قیمت')
            ->assertSee('مرتب‌سازی بر اساس موجودی قابل فروش')
            ->assertSee('sort=price_rial', false)
            ->assertSee('sort=stock_available', false)
            ->assertSee('aria-label="ویرایش"', false)
            ->assertSee('aria-label="حذف"', false);
    }

    public function test_admin_products_table_can_search_by_name_or_sku(): void
    {
        $this->product('دریل صنعتی', ['sku' => 'DRILL-100']);
        $this->product('پمپ آب', ['sku' => 'PUMP-200']);

        $response = $this->actingAs($this->admin())
            ->get(route('admin.products.index', ['search' => 'دریل']));

        $response->assertOk()
            ->assertSee('دریل صنعتی')
            ->assertDontSee('پمپ آب');

        $this->actingAs($this->admin())
            ->get(route('admin.products.index', ['search' => 'PUMP-200']))
            ->assertOk()
            ->assertSee('پمپ آب')
            ->assertDontSee('دریل صنعتی');
    }

    public function test_admin_products_table_can_filter_by_status(): void
    {
        $this->product('محصول فعال', ['status' => ProductStatus::Active]);
        $this->product('محصول پیش‌نویس', ['status' => ProductStatus::Draft]);

        $response = $this->actingAs($this->admin())
            ->get(route('admin.products.index', ['status' => ProductStatus::Draft->value]));

        $response->assertOk()
            ->assertSee('محصول پیش‌نویس')
            ->assertDontSee('محصول فعال');
    }

    public function test_admin_products_table_sorts_by_price_and_available_stock(): void
    {
        $this->product('ارزان', ['price_rial' => 100_000], onHand: 4);
        $this->product('گران', ['price_rial' => 900_000], onHand: 30);
        $this->product('متوسط', ['price_rial' => 500_000], onHand: 12);

        $this->actingAs($this->admin())
            ->get(route('admin.products.index', ['sort' => 'price_rial', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['ارزان', 'متوسط', 'گران']);

        $this->actingAs($this->admin())
            ->get(route('admin.products.index', ['sort' => 'stock_available', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['گران', 'متوسط', 'ارزان']);
    }
}
