<?php

namespace Tests\Feature\Storefront;

use App\Enums\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_listing_shows_only_active_products_and_supports_filters(): void
    {
        $brand = Brand::create(['name' => 'برند ابزار', 'slug' => 'tool-brand']);
        $otherBrand = Brand::create(['name' => 'برند دیگر', 'slug' => 'other-brand']);
        $parent = Category::create(['name' => 'ابزار صنعتی', 'slug' => 'industrial-tools', 'sort_order' => 1]);
        $child = Category::create(['name' => 'دریل', 'slug' => 'drills', 'parent_id' => $parent->id, 'sort_order' => 1]);
        $otherCategory = Category::create(['name' => 'تجهیزات برقی', 'slug' => 'electrical', 'sort_order' => 2]);
        $inactiveCategory = Category::create(['name' => 'دسته غیرفعال', 'slug' => 'inactive-category', 'is_active' => false]);

        $active = $this->makeProduct([
            'brand_id' => $brand->id,
            'name' => 'دریل چکشی صنعتی',
            'slug' => 'industrial-hammer-drill',
            'sku' => 'DRILL-100',
            'price_rial' => 8_500_000,
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ], [$child]);
        $other = $this->makeProduct([
            'brand_id' => $otherBrand->id,
            'name' => 'کابل برق صنعتی',
            'slug' => 'industrial-cable',
            'sku' => 'CABLE-200',
            'price_rial' => 3_000_000,
            'status' => ProductStatus::Active,
            'published_at' => now()->subDay(),
        ], [$otherCategory]);
        $this->makeProduct([
            'name' => 'محصول پیش‌نویس',
            'slug' => 'draft-product',
            'status' => ProductStatus::Draft,
        ], [$parent]);
        $this->makeProduct([
            'name' => 'محصول غیرفعال',
            'slug' => 'inactive-product',
            'status' => ProductStatus::Inactive,
            'published_at' => now(),
        ], [$parent]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('دریل چکشی صنعتی')
            ->assertSee('کابل برق صنعتی')
            ->assertDontSee('محصول پیش‌نویس')
            ->assertDontSee('محصول غیرفعال');

        $this->get(route('products.index', ['search' => 'DRILL']))
            ->assertOk()
            ->assertSee('دریل چکشی صنعتی')
            ->assertDontSee('کابل برق صنعتی');

        $this->get(route('products.index', ['category' => $parent->id]))
            ->assertOk()
            ->assertSee('دریل چکشی صنعتی')
            ->assertDontSee('کابل برق صنعتی');

        $this->get(route('products.index', ['brand' => $otherBrand->id]))
            ->assertOk()
            ->assertSee('کابل برق صنعتی')
            ->assertDontSee('دریل چکشی صنعتی');

        $this->get(route('products.index', ['category' => $inactiveCategory->id]))
            ->assertOk()
            ->assertSee('محصولی با این مشخصات یافت نشد')
            ->assertDontSee($active->name)
            ->assertDontSee($other->name);
    }

    public function test_product_listing_treats_search_wildcards_literally(): void
    {
        $category = Category::create(['name' => 'ابزار', 'slug' => 'tools']);
        $this->makeProduct([
            'name' => 'دریل 100% حرفه‌ای',
            'slug' => 'drill-pro',
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ], [$category]);
        $this->makeProduct([
            'name' => 'آچار معمولی',
            'slug' => 'ordinary-wrench',
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ], [$category]);

        $this->get(route('products.index', ['search' => '%']))
            ->assertOk()
            ->assertSee('دریل 100% حرفه‌ای')
            ->assertDontSee('آچار معمولی');
    }

    public function test_product_detail_renders_active_product_and_rejects_hidden_or_mismatched_routes(): void
    {
        $category = Category::create(['name' => 'ابزار دقیق', 'slug' => 'precision-tools']);
        $product = $this->makeProduct([
            'name' => 'میکرومتر دیجیتال',
            'slug' => 'digital-micrometer',
            'sku' => 'MIC-500',
            'description' => 'دقت اندازه‌گیری بالا برای کارگاه‌های صنعتی.',
            'price_rial' => 12_000_000,
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ], [$category], ['quantity_on_hand' => 4, 'base_cost_rial' => 9_876_543]);
        $product->images()->create([
            'path' => 'products/micrometer.jpg',
            'alt' => 'میکرومتر دیجیتال',
            'is_default' => true,
            'sort_order' => 1,
        ]);
        $inactive = $this->makeProduct([
            'name' => 'محصول غیرفعال',
            'slug' => 'hidden-product',
            'status' => ProductStatus::Inactive,
            'published_at' => now(),
        ], [$category]);

        $this->get(route('products.show', ['id' => $product->id, 'slug' => $product->slug]))
            ->assertOk()
            ->assertSee('میکرومتر دیجیتال')
            ->assertSee('12,000,000 ریال')
            ->assertSee('موجود در انبار')
            ->assertSee('ابزار دقیق')
            ->assertSee('دقت اندازه‌گیری بالا')
            ->assertDontSee('9,876,543');

        $this->get(route('products.show', ['id' => $product->id, 'slug' => 'wrong-slug']))
            ->assertNotFound();
        $this->get(route('products.show', ['id' => $inactive->id, 'slug' => $inactive->slug]))
            ->assertNotFound();
        $this->get('/products/not-a-number/test')
            ->assertNotFound();
    }

    public function test_category_page_shows_active_descendants_and_rejects_inactive_categories(): void
    {
        $parent = Category::create(['name' => 'قطعات خودرو', 'slug' => 'car-parts', 'sort_order' => 1]);
        $child = Category::create(['name' => 'ترمز', 'slug' => 'brakes', 'parent_id' => $parent->id, 'sort_order' => 1]);
        $inactiveChild = Category::create(['name' => 'دسته پنهان', 'slug' => 'hidden-child', 'parent_id' => $parent->id, 'is_active' => false]);
        $inactiveParent = Category::create(['name' => 'دسته غیرفعال', 'slug' => 'inactive-parent', 'is_active' => false]);

        $visible = $this->makeProduct([
            'name' => 'لنت ترمز جلو',
            'slug' => 'front-brake-pad',
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ], [$child]);
        $hidden = $this->makeProduct([
            'name' => 'محصول دسته پنهان',
            'slug' => 'hidden-category-product',
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ], [$inactiveChild]);

        $this->get(route('categories.show', ['id' => $parent->id, 'slug' => $parent->slug]))
            ->assertOk()
            ->assertSee('قطعات خودرو')
            ->assertSee('ترمز')
            ->assertSee($visible->name)
            ->assertDontSee($hidden->name)
            ->assertDontSee('دسته پنهان');

        $this->get(route('categories.show', ['id' => $parent->id, 'slug' => 'wrong-slug']))
            ->assertNotFound();
        $this->get(route('categories.show', ['id' => $inactiveParent->id, 'slug' => $inactiveParent->slug]))
            ->assertNotFound();
    }

    public function test_homepage_links_to_catalog_pages_and_counts_nested_products(): void
    {
        $root = Category::create(['name' => 'دسته ریشه', 'slug' => 'root-category', 'sort_order' => 1]);
        $child = Category::create(['name' => 'دسته فرزند', 'slug' => 'child-category', 'parent_id' => $root->id]);
        $product = $this->makeProduct([
            'name' => 'محصول فرزند',
            'slug' => 'child-product',
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ], [$child]);

        $this->get('/')
            ->assertOk()
            ->assertSee(route('categories.show', ['id' => $root->id, 'slug' => $root->slug]), false)
            ->assertSee(route('products.show', ['id' => $product->id, 'slug' => $product->slug]), false)
            ->assertSee('1 محصول فعال')
            ->assertSee(route('products.index'), false);
    }

    private function makeProduct(array $attributes, array $categories = [], array $inventory = []): Product
    {
        $product = Product::create($attributes + ['price_rial' => 1_000_000]);

        foreach ($categories as $index => $category) {
            $product->categories()->attach($category, [
                'is_primary' => $index === 0,
                'sort_order' => $index + 1,
            ]);
        }

        if ($inventory !== []) {
            $product->inventory()->create($inventory + ['reorder_point' => 0]);
        }

        return $product;
    }
}
