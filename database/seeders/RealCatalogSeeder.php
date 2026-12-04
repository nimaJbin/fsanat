<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RealCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesPath = base_path('myData/products/categories.json');
        $inventoryPath = base_path('myData/products/inventory.json');

        if (! is_file($categoriesPath) || ! is_file($inventoryPath)) {
            throw new RuntimeException('Real catalog JSON files were not found under myData/products.');
        }

        /** @var array<int, array{id: int, parent_id: ?int, title: string, slug: string}> $categoriesData */
        $categoriesData = json_decode((string) file_get_contents($categoriesPath), true, 512, JSON_THROW_ON_ERROR);

        /** @var array<int, array<string, mixed>> $inventoryData */
        $inventoryData = json_decode((string) file_get_contents($inventoryPath), true, 512, JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($categoriesData, $inventoryData): void {
            $categoryMap = $this->seedCategories($categoriesData);
            $this->seedProducts($inventoryData, $categoryMap);
        });
    }

    /**
     * @param  array<int, array{id: int, parent_id: ?int, title: string, slug: string}>  $categoriesData
     * @return array<int, int> Map of JSON category id => DB category id
     */
    private function seedCategories(array $categoriesData): array
    {
        $categoryMap = [];
        $categoriesBySourceId = [];

        foreach ($categoriesData as $index => $item) {
            $sourceId = (int) $item['id'];
            $slug = trim((string) $item['slug']);

            $category = Category::withTrashed()
                ->where('source_id', $sourceId)
                ->orWhere('slug', $slug)
                ->first() ?? new Category;

            if ($category->trashed()) {
                $category->restore();
            }

            $category->fill([
                'source_id' => $sourceId,
                'name' => trim((string) $item['title']),
                'slug' => $slug,
                'sort_order' => $index + 1,
                'is_active' => true,
            ])->save();

            $categoryMap[$sourceId] = $category->id;
            $categoriesBySourceId[$sourceId] = $category;
        }

        foreach ($categoriesData as $item) {
            $sourceId = (int) $item['id'];
            $parentSourceId = $item['parent_id'] !== null ? (int) $item['parent_id'] : null;
            $parentDbId = $parentSourceId !== null ? ($categoryMap[$parentSourceId] ?? null) : null;

            $category = $categoriesBySourceId[$sourceId];
            if ($category->parent_id !== $parentDbId) {
                $category->update(['parent_id' => $parentDbId]);
            }
        }

        return $categoryMap;
    }

    /**
     * @param  array<int, array<string, mixed>>  $inventoryData
     * @param  array<int, int>  $categoryMap
     */
    private function seedProducts(array $inventoryData, array $categoryMap): void
    {
        /** @var array<string, int> $usedSlugs */
        $usedSlugs = Product::withTrashed()
            ->whereNotNull('slug')
            ->pluck('id', 'slug')
            ->all();

        foreach ($inventoryData as $item) {
            $row = (int) $item['row'];
            $name = trim((string) $item['name']);

            $product = Product::withTrashed()
                ->where('source_row', $row)
                ->first() ?? new Product;

            if ($product->trashed()) {
                $product->restore();
            }

            $rawSlug = isset($item['slug']) && trim((string) $item['slug']) !== ''
                ? (string) $item['slug']
                : $name;
            $slug = $this->uniquePersianSlug($rawSlug, $row, $product->exists ? $product->id : null, $usedSlugs);

            $product->fill([
                'source_row' => $row,
                'sku' => isset($item['sku']) && trim((string) $item['sku']) !== ''
                    ? trim((string) $item['sku'])
                    : $product->sku,
                'name' => $name,
                'slug' => $slug,
                'description' => isset($item['description']) ? (string) $item['description'] : $product->description,
                'price_rial' => $item['sell_price'] !== null ? (int) $item['sell_price'] : null,
                'status' => $product->exists ? $product->status : ProductStatus::Active,
                'published_at' => $product->published_at ?? now(),
            ])->save();

            $usedSlugs[$slug] = $product->id;

            $categoryId = isset($item['category_id'])
                ? ($categoryMap[(int) $item['category_id']] ?? null)
                : null;

            if ($categoryId !== null) {
                $product->categories()->sync([
                    $categoryId => ['is_primary' => true, 'sort_order' => 1],
                ]);
            }

            $product->inventory()->updateOrCreate(
                ['product_id' => $product->id],
                [
                    'quantity_on_hand' => max(0, (int) ($item['quantity'] ?? 0)),
                    'base_cost_rial' => $item['buy_price'] !== null ? (int) $item['buy_price'] : null,
                ]
            );
        }
    }

    /**
     * @param  array<string, int>  $usedSlugs
     */
    private function uniquePersianSlug(string $value, int $row, ?int $ignoreProductId, array $usedSlugs): string
    {
        $baseSlug = $this->persianSlug($value);
        if ($baseSlug === '') {
            $baseSlug = 'product-'.$row;
        }

        $candidate = $baseSlug;
        $suffix = 2;

        while (isset($usedSlugs[$candidate]) && $usedSlugs[$candidate] !== $ignoreProductId) {
            $candidate = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    private function persianSlug(string $value): string
    {
        $normalized = strtr($value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            'ي' => 'ی', 'ك' => 'ک', 'ة' => 'ه',
        ]);

        $normalized = mb_strtolower($normalized, 'UTF-8');
        $normalized = preg_replace('/[\x{200C}\s._\/\\\\|،,()\[\]{}]+/u', '-', $normalized) ?? '';
        $normalized = preg_replace('/[^\p{L}\p{N}-]+/u', '', $normalized) ?? '';
        $normalized = preg_replace('/-+/', '-', $normalized) ?? '';

        return trim($normalized, '-');
    }
}
