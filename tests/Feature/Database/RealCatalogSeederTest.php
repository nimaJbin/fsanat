<?php

namespace Tests\Feature\Database;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use Database\Seeders\RealCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RealCatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_real_catalog_seeder_preserves_existing_records_and_imports_real_data_idempotently(): void
    {
        if (! is_file(base_path('myData/products/categories.json')) || ! is_file(base_path('myData/products/inventory.json'))) {
            $this->markTestSkipped('Local real catalog data files are not available.');
        }

        $existingCategory = Category::create([
            'name' => 'دسته قبلی',
            'slug' => 'existing-category',
            'sort_order' => 1,
        ]);

        $existingProduct = Product::create([
            'sku' => 'OLD-1',
            'name' => 'محصول قبلی',
            'slug' => 'existing-product',
            'price_rial' => 1_000_000,
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ]);

        $this->seed(RealCatalogSeeder::class);

        $this->assertDatabaseHas('categories', ['id' => $existingCategory->id, 'slug' => 'existing-category']);
        $this->assertDatabaseHas('products', ['id' => $existingProduct->id, 'sku' => 'OLD-1']);

        $this->assertSame(53, Category::count());
        $this->assertSame(692, Product::count());

        $childCategory = Category::where('slug', 'دستگیره-و-زبانه-درب-خودرو')->firstOrFail();
        $parentCategory = Category::where('slug', 'قفل-و-شیشه-بالابر-خودرو')->firstOrFail();
        $this->assertSame($parentCategory->id, $childCategory->parent_id);

        $firstImported = Product::where('slug', 'دستگیره-141')->firstOrFail();
        $this->assertNull($firstImported->sku);
        $this->assertNull($firstImported->price_rial);
        $this->assertSame(16, $firstImported->inventory->quantity_on_hand);
        $this->assertSame($childCategory->id, $firstImported->categories()->firstOrFail()->id);

        // Duplicate names receive deterministic unique Persian slugs
        $samandSlugs = Product::where('name', 'روکش داشبورد سمند')->orderBy('id')->pluck('slug')->all();
        $this->assertSame([
            'روکش-داشبورد-سمند',
            'روکش-داشبورد-سمند-2',
            'روکش-داشبورد-سمند-3',
        ], $samandSlugs);

        // Re-running the seeder is idempotent
        $this->seed(RealCatalogSeeder::class);
        $this->assertSame(53, Category::count());
        $this->assertSame(692, Product::count());
    }

    public function test_products_can_be_saved_without_optional_json_fields_and_have_multiple_images_with_default(): void
    {
        $product = Product::create([
            'name' => 'کالای بدون قیمت و کد',
            'status' => ProductStatus::Active,
            'published_at' => now(),
        ]);

        $this->assertNull($product->sku);
        $this->assertNull($product->slug);
        $this->assertNull($product->price_rial);

        $product->images()->createMany([
            ['path' => 'products/a-1.jpg', 'is_default' => false, 'sort_order' => 2],
            ['path' => 'products/a-main.jpg', 'is_default' => true, 'sort_order' => 1],
        ]);

        $this->assertCount(2, $product->images);
        $this->assertSame('products/a-main.jpg', $product->defaultImage?->path);
    }
}
