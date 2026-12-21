<?php

namespace App\Actions\Import;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\ImportBatch;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use JsonException;
use Throwable;

class ImportCatalog
{
    /**
     * Validate and import the uploaded JSON catalog files.
     *
     * The upsert logic mirrors Database\Seeders\RealCatalogSeeder but works on
     * decoded arrays so user-owned myData files are never overwritten.
     */
    public function __invoke(UploadedFile $categoriesFile, UploadedFile $inventoryFile): ImportBatch
    {
        $categoriesData = $this->decode($categoriesFile, 'categories');
        $inventoryData = $this->decode($inventoryFile, 'inventory');

        $this->validateShape($categoriesData, $inventoryData);

        $batch = ImportBatch::query()->create([
            'categories_file' => $categoriesFile->getClientOriginalName(),
            'inventory_file' => $inventoryFile->getClientOriginalName(),
            'status' => ImportBatch::STATUS_PENDING,
            'categories_count' => count($categoriesData),
            'products_count' => count($inventoryData),
            'preview' => [
                'categories' => count($categoriesData),
                'products' => count($inventoryData),
                'sample_categories' => collect($categoriesData)->take(5)->pluck('title')->values()->all(),
                'sample_products' => collect($inventoryData)->take(5)->pluck('name')->values()->all(),
            ],
        ]);

        try {
            DB::transaction(function () use ($categoriesData, $inventoryData): void {
                $categoryMap = $this->seedCategories($categoriesData);
                $this->seedProducts($inventoryData, $categoryMap);
            });
        } catch (Throwable $exception) {
            $batch->update(['status' => ImportBatch::STATUS_FAILED]);

            throw $exception;
        }

        $batch->update(['status' => ImportBatch::STATUS_COMPLETED]);

        return $batch->refresh();
    }

    /** @return array<int, array<string, mixed>> */
    private function decode(UploadedFile $file, string $field): array
    {
        try {
            $decoded = json_decode($file->getContent(), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw ValidationException::withMessages([$field => 'فایل JSON معتبر نیست.']);
        }

        if (! is_array($decoded) || ! array_is_list($decoded)) {
            throw ValidationException::withMessages([$field => 'ساختار فایل JSON باید یک آرایه باشد.']);
        }

        return $decoded;
    }

    /**
     * @param  array<int, array<string, mixed>>  $categoriesData
     * @param  array<int, array<string, mixed>>  $inventoryData
     */
    private function validateShape(array $categoriesData, array $inventoryData): void
    {
        foreach ($categoriesData as $index => $item) {
            if (! is_array($item) || ! isset($item['id'], $item['title'], $item['slug'])) {
                throw ValidationException::withMessages([
                    'categories' => "ردیف {$index} فاقد id/title/slug است.",
                ]);
            }
        }

        foreach ($inventoryData as $index => $item) {
            if (! is_array($item) || ! array_key_exists('row', $item) || ! isset($item['name'])) {
                throw ValidationException::withMessages([
                    'inventory' => "ردیف {$index} فاقد row/name است.",
                ]);
            }
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $categoriesData
     * @return array<int, int> Map of JSON category id to database category id
     */
    private function seedCategories(array $categoriesData): array
    {
        $categoryMap = [];
        $categoriesByJsonId = [];

        foreach ($categoriesData as $index => $item) {
            $jsonId = (int) $item['id'];
            $slug = trim((string) $item['slug']);

            $category = Category::withTrashed()->where('slug', $slug)->first() ?? new Category;

            if ($category->trashed()) {
                $category->restore();
            }

            $category->fill([
                'name' => trim((string) $item['title']),
                'slug' => $slug,
                'sort_order' => $index + 1,
                'is_active' => true,
            ])->save();

            $categoryMap[$jsonId] = $category->id;
            $categoriesByJsonId[$jsonId] = $category;
        }

        foreach ($categoriesData as $item) {
            $jsonId = (int) $item['id'];
            $parentJsonId = isset($item['parent_id']) && $item['parent_id'] !== null
                ? (int) $item['parent_id']
                : null;
            $parentDbId = $parentJsonId !== null ? ($categoryMap[$parentJsonId] ?? null) : null;

            $category = $categoriesByJsonId[$jsonId];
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
        /** @var array<string, int> $seenBaseCounts */
        $seenBaseCounts = [];

        foreach ($inventoryData as $item) {
            $row = (int) $item['row'];
            $name = trim((string) $item['name']);

            $rawSlug = isset($item['slug']) && trim((string) $item['slug']) !== ''
                ? (string) $item['slug']
                : $name;
            $baseSlug = $this->persianSlug($rawSlug);
            if ($baseSlug === '') {
                $baseSlug = 'product-'.$row;
            }

            $occurrence = ($seenBaseCounts[$baseSlug] ?? 0) + 1;
            $seenBaseCounts[$baseSlug] = $occurrence;
            $slug = $occurrence === 1 ? $baseSlug : $baseSlug.'-'.$occurrence;

            $product = Product::withTrashed()->where('slug', $slug)->first() ?? new Product;

            if ($product->trashed()) {
                $product->restore();
            }

            $product->fill([
                'sku' => isset($item['sku']) && trim((string) $item['sku']) !== ''
                    ? trim((string) $item['sku'])
                    : $product->sku,
                'name' => $name,
                'slug' => $slug,
                'description' => isset($item['description']) ? (string) $item['description'] : $product->description,
                'price_rial' => isset($item['sell_price']) && $item['sell_price'] !== null
                    ? (int) $item['sell_price']
                    : null,
                'status' => $product->exists ? $product->status : ProductStatus::Active,
                'published_at' => $product->published_at ?? now(),
            ])->save();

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
                    'base_cost_rial' => isset($item['buy_price']) && $item['buy_price'] !== null
                        ? (int) $item['buy_price']
                        : null,
                ]
            );
        }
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
