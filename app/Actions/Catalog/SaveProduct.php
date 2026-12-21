<?php

namespace App\Actions\Catalog;

use App\Enums\ProductStatus;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SaveProduct
{
    public function __invoke(array $data, User $actor, ?Product $product = null): Product
    {
        return DB::transaction(function () use ($data, $actor, $product): Product {
            $product ??= new Product;
            $productData = Arr::except($data, [
                'primary_category_id', 'category_ids', 'quantity_on_hand',
                'reorder_point', 'base_cost_rial', 'images', 'image_alts',
                'remove_images', 'default_image',
            ]);
            $productData['published_at'] = $data['status'] === ProductStatus::Active->value
                ? ($product->published_at ?? now())
                : null;
            $product->fill($productData)->save();

            $categoryIds = collect([$data['primary_category_id'], ...($data['category_ids'] ?? [])])
                ->map(fn ($id): int => (int) $id)
                ->unique()
                ->values();
            $product->categories()->sync($categoryIds->mapWithKeys(fn (int $id): array => [
                $id => ['is_primary' => $id === (int) $data['primary_category_id']],
            ])->all());

            $inventory = $product->inventory()->firstOrNew();
            $previousQuantity = $inventory->exists ? $inventory->quantity_on_hand : 0;
            $inventory->fill([
                'quantity_on_hand' => $data['quantity_on_hand'],
                'reorder_point' => $data['reorder_point'],
                'base_cost_rial' => $data['base_cost_rial'] ?? null,
            ])->save();

            $quantityDelta = (int) $data['quantity_on_hand'] - $previousQuantity;
            if ($quantityDelta !== 0) {
                $inventory->movements()->create([
                    'actor_id' => $actor->id,
                    'type' => $inventory->wasRecentlyCreated ? 'receipt' : 'adjustment',
                    'quantity_delta' => $quantityDelta,
                    'quantity_after' => $data['quantity_on_hand'],
                    'reference_type' => Product::class,
                    'reference_id' => $product->id,
                    'reason' => $inventory->wasRecentlyCreated ? 'موجودی اولیه محصول' : 'ویرایش موجودی از فرم محصول',
                ]);
            }

            $this->syncImages($product, $data);

            return $product->load(['brand', 'categories', 'inventory', 'images']);
        });
    }

    private function syncImages(Product $product, array $data): void
    {
        $removeIds = collect($data['remove_images'] ?? [])
            ->map(fn ($id): int => (int) $id)
            ->filter()
            ->all();

        if ($removeIds !== []) {
            $removable = $product->images()->whereIn('id', $removeIds)->get();
            foreach ($removable as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        foreach ($data['image_alts'] ?? [] as $id => $alt) {
            if (! is_numeric($id)) {
                continue;
            }
            $product->images()->whereKey((int) $id)->update([
                'alt' => $this->cleanAlt($alt),
            ]);
        }

        $uploaded = [];
        foreach ($data['images'] ?? [] as $index => $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store('products/'.$product->id, 'public');
            if ($path === false) {
                throw new RuntimeException('ذخیرهٔ تصویر محصول ناموفق بود.');
            }

            $uploaded[$index] = $product->images()->create([
                'path' => $path,
                'alt' => $this->cleanAlt($data['image_alts'][$index] ?? null),
                'is_default' => false,
                'sort_order' => ($product->images()->max('sort_order') ?? 0) + 1,
            ]);
        }

        $images = $product->images()->orderBy('sort_order')->orderBy('id')->get();
        $defaultId = $this->resolveDefaultImageId($data['default_image'] ?? null, $uploaded, $images)
            ?? $images->first()?->id;

        $product->images()->update(['is_default' => false]);
        if ($defaultId !== null) {
            $product->images()->whereKey($defaultId)->update(['is_default' => true]);
        }
    }

    /** @param array<int|string, ProductImage> $uploaded */
    private function resolveDefaultImageId(mixed $selection, array $uploaded, $images): ?int
    {
        if (! is_string($selection)) {
            return null;
        }

        if (str_starts_with($selection, 'existing:')) {
            $id = (int) substr($selection, strlen('existing:'));

            return $images->contains(fn (ProductImage $image): bool => $image->id === $id) ? $id : null;
        }

        if (str_starts_with($selection, 'new:')) {
            return $uploaded[(int) substr($selection, strlen('new:'))]?->id;
        }

        return null;
    }

    private function cleanAlt(mixed $alt): ?string
    {
        if (! is_string($alt)) {
            return null;
        }

        $alt = trim(strip_tags($alt));

        return $alt === '' ? null : mb_substr($alt, 0, 255);
    }
}
