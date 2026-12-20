<?php

namespace App\Queries\Storefront;

use App\Enums\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class GetHomePageCatalog
{
    private const CATEGORY_ICONS = [
        'ti-tool',
        'ti-settings',
        'ti-bolt',
        'ti-shield-check',
        'ti-ruler-2',
        'ti-droplet',
        'ti-building-factory-2',
        'ti-tag',
    ];

    public function __construct(private readonly ProductCardPresenter $presenter) {}

    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        $products = $this->products(20);
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'parent_id', 'name', 'slug', 'sort_order']);
        $directCounts = $this->activeProductCounts();
        $categoryCards = $categories
            ->whereNull('parent_id')
            ->take(8)
            ->values()
            ->map(fn (Category $category, int $index): array => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'url' => route('categories.show', ['id' => $category->id, 'slug' => $category->slug]),
                'description' => number_format($this->categoryProductCount($category->id, $categories, $directCounts)).' محصول فعال',
                'icon' => self::CATEGORY_ICONS[$index % count(self::CATEGORY_ICONS)],
            ])->all();

        return [
            'is_preview' => false,
            'copyright_year' => now()->year,
            'categories' => $categoryCards,
            'offers' => array_slice($products, 0, 5),
            'featured_products' => array_slice($products, 0, 4),
            'new_products' => array_slice($products, 4, 4) ?: array_slice($products, 0, 4),
            'best_products' => array_slice($products, 8, 4) ?: array_slice($products, 0, 4),
            'ready_products' => array_values(array_slice(array_filter($products, fn (array $product): bool => $product['available']), 0, 4)),
            'brands' => Brand::query()->where('is_active', true)
                ->whereHas('products', fn ($query) => $query->where('status', ProductStatus::Active))
                ->orderBy('name')->limit(12)->pluck('name')->all(),
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function products(int $limit): array
    {
        return Product::query()
            ->where('status', ProductStatus::Active)
            ->with([
                'brand:id,name',
                'categories' => fn ($query) => $query->where('categories.is_active', true),
                'inventory:product_id,quantity_on_hand,quantity_reserved',
                'images:id,product_id,path,alt,is_default,sort_order',
            ])
            ->latest('published_at')
            ->latest('id')
            ->limit($limit)
            ->get()
            ->map(fn (Product $product): array => ($this->presenter)($product))
            ->all();
    }

    /** @return array<int, int> */
    private function activeProductCounts(): array
    {
        return DB::table('category_product')
            ->join('products', 'products.id', '=', 'category_product.product_id')
            ->where('products.status', ProductStatus::Active->value)
            ->whereNull('products.deleted_at')
            ->groupBy('category_product.category_id')
            ->selectRaw('category_product.category_id as category_id, COUNT(*) as aggregate')
            ->pluck('aggregate', 'category_id')
            ->map(fn ($count): int => (int) $count)
            ->all();
    }

    /** @param \Illuminate\Support\Collection<int, Category> $categories
     * @param  array<int, int>  $directCounts
     */
    private function categoryProductCount(int $categoryId, $categories, array $directCounts, array $visited = []): int
    {
        if (isset($visited[$categoryId])) {
            return 0;
        }
        $visited[$categoryId] = true;

        $children = $categories->where('parent_id', $categoryId)->pluck('id')->all();
        $total = $directCounts[$categoryId] ?? 0;

        foreach ($children as $childId) {
            $total += $this->categoryProductCount($childId, $categories, $directCounts, $visited);
        }

        return $total;
    }
}
