<?php

namespace App\Queries\Storefront;

use App\Enums\ProductStatus;
use App\Models\Product;

class GetProductDetail
{
    public function __invoke(int $id, string $slug): ?array
    {
        $product = Product::query()
            ->where('status', ProductStatus::Active)
            ->where('id', $id)
            ->where('slug', $slug)
            ->with([
                'brand:id,name',
                'categories' => fn ($query) => $query->where('categories.is_active', true),
                'inventory:product_id,quantity_on_hand,quantity_reserved',
                'images:id,product_id,path,alt,is_default,sort_order',
            ])
            ->first();

        if (! $product) {
            return null;
        }

        $available = max(0, ($product->inventory?->quantity_on_hand ?? 0) - ($product->inventory?->quantity_reserved ?? 0));

        $images = $product->images
            ->sortBy(fn ($img): string => sprintf(
                '%d-%06d-%06d',
                $img->is_default ? 0 : 1,
                $img->sort_order,
                $img->id
            ))
            ->map(fn ($img): array => [
                'id' => $img->id,
                'path' => $img->path,
                'url' => asset('storage/'.ltrim($img->path, '/')),
                'alt' => $img->alt ?: $product->name,
                'is_default' => (bool) $img->is_default,
            ])
            ->values()
            ->all();

        $primaryCategory = $product->categories->firstWhere('pivot.is_primary', true)
            ?? $product->categories->first();
        $categories = $product->categories
            ->map(fn ($category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'url' => route('categories.show', ['id' => $category->id, 'slug' => $category->slug]),
            ])
            ->values()
            ->all();

        return [
            'id' => $product->id,
            'sku' => $product->sku,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'price_rial' => $product->price_rial,
            'price_formatted' => $product->price_rial !== null
                ? number_format($product->price_rial).' ریال'
                : 'استعلام قیمت',
            'brand' => $product->brand?->name,
            'categories' => $categories,
            'primary_category' => $primaryCategory ? [
                'id' => $primaryCategory->id,
                'name' => $primaryCategory->name,
                'slug' => $primaryCategory->slug,
                'url' => route('categories.show', ['id' => $primaryCategory->id, 'slug' => $primaryCategory->slug]),
            ] : null,
            'available' => $available > 0,
            'stock' => $available > 0 ? 'موجود در انبار' : 'ناموجود',
            'stock_variant' => $available > 0 ? 'available' : 'unavailable',
            'quantity_on_hand' => $product->inventory?->quantity_on_hand ?? 0,
            'quantity_reserved' => $product->inventory?->quantity_reserved ?? 0,
            'quantity_available' => $available,
            'images' => $images,
            'default_image_url' => $images[0]['url'] ?? asset('images/samples/images.png'),
            'default_image_alt' => $images[0]['alt'] ?? $product->name,
            'requires_approval' => $product->requires_approval,
        ];
    }
}
