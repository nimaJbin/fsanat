<?php

namespace Tests\Feature\Admin;

use App\Enums\ProductStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageGalleryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_owner_can_create_product_with_images_and_choose_default(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Owner]);
        $category = Category::create(['name' => 'ابزار صنعتی', 'slug' => 'tools']);
        $second = UploadedFile::fake()->image('second.jpg');
        $first = UploadedFile::fake()->image('first.png');

        $this->actingAs($owner)->post(route('admin.products.store'), $this->productData($category) + [
            'images' => [$first, $second],
            'default_image' => 'new:1',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();
        $this->assertCount(2, $product->images);

        $default = $product->images()->where('is_default', true)->firstOrFail();
        $this->assertSame($second->getClientOriginalExtension(), pathinfo($default->path, PATHINFO_EXTENSION));
        $this->assertStringStartsWith('products/'.$product->id.'/', $default->path);
        Storage::disk('public')->assertExists($default->path);
        $this->assertSame(1, $product->images()->where('is_default', false)->count());
    }

    public function test_owner_can_replace_remove_and_relabel_product_images(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Owner]);
        $category = Category::create(['name' => 'ابزار صنعتی', 'slug' => 'tools']);
        $product = Product::create($this->productData($category));

        $removed = $product->images()->create([
            'path' => 'products/'.$product->id.'/old-one.jpg',
            'alt' => 'تصویر قدیمی',
            'is_default' => true,
            'sort_order' => 1,
        ]);
        $kept = $product->images()->create([
            'path' => 'products/'.$product->id.'/old-two.jpg',
            'is_default' => false,
            'sort_order' => 2,
        ]);
        Storage::disk('public')->put($removed->path, 'old');
        Storage::disk('public')->put($kept->path, 'old');
        $new = UploadedFile::fake()->image('new.png');

        $this->actingAs($owner)->put(route('admin.products.update', $product), $this->productData($category) + [
            'remove_images' => [$removed->id],
            'image_alts' => [$kept->id => 'تصویر جانبی ابزار'],
            'default_image' => 'existing:'.$kept->id,
            'images' => [$new],
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('product_images', ['id' => $removed->id]);
        Storage::disk('public')->assertMissing($removed->path);

        $updatedKept = $product->images()->findOrFail($kept->id);
        $this->assertSame('تصویر جانبی ابزار', $updatedKept->alt);
        $this->assertTrue((bool) $updatedKept->is_default);
        $this->assertCount(2, $product->images()->get());
        $this->assertSame(0, $product->images()->whereKeyNot($kept->id)->where('is_default', true)->count());
    }

    public function test_invalid_image_upload_is_rejected(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Owner]);
        $category = Category::create(['name' => 'ابزار صنعتی', 'slug' => 'tools']);

        $this->actingAs($owner)->post(route('admin.products.store'), $this->productData($category) + [
            'images' => [UploadedFile::fake()->create('notes.txt', 10, 'text/plain')],
        ])->assertSessionHasErrors('images.0');

        $this->assertSame(0, Product::count());
    }

    public function test_product_detail_and_homepage_use_uploaded_images(): void
    {
        $category = Category::create(['name' => 'ابزار صنعتی', 'slug' => 'tools']);
        $product = Product::create($this->productData($category));
        $image = $product->images()->create([
            'path' => 'products/'.$product->id.'/hero.jpg',
            'alt' => 'نمای کلی دریل',
            'is_default' => true,
            'sort_order' => 1,
        ]);
        Storage::disk('public')->put($image->path, 'image');
        $url = asset('storage/'.$image->path);

        $this->get(route('products.show', ['id' => $product->id, 'slug' => $product->slug]))
            ->assertOk()
            ->assertSee($url, false)
            ->assertSee('نمای کلی دریل');

        $this->get('/')
            ->assertOk()
            ->assertSee($url, false);
    }

    private function productData(Category $category): array
    {
        return [
            'primary_category_id' => $category->id,
            'sku' => 'IMG-100',
            'name' => 'دریل صنعتی',
            'slug' => 'imaged-industrial-drill',
            'description' => 'دریل صنعتی با تصاویر کاتالوگ.',
            'price_rial' => 6_000_000,
            'quantity_on_hand' => 5,
            'reorder_point' => 1,
            'status' => ProductStatus::Active->value,
        ];
    }
}
