<?php

namespace App\Queries\Storefront;

use App\Models\Product;

class ProductCardPresenter
{
    /** @return array<string, mixed> */
    public function __invoke(Product $product): array
    {
        $available = max(0, ($product->inventory?->quantity_on_hand ?? 0) - ($product->inventory?->quantity_reserved ?? 0));
        $image = $product->images->sortBy(fn ($img): string => sprintf(
            '%d-%06d-%06d',
            $img->is_default ? 0 : 1,
            $img->sort_order,
            $img->id
        ))->first();
        $primaryCategory = $product->categories->firstWhere('pivot.is_primary', true)
            ?? $product->categories->first();
        $specs = array_values(array_filter([
            $product->sku,
            $primaryCategory?->name,
        ]));

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'url' => $product->slug
                ? route('products.show', ['id' => $product->id, 'slug' => $product->slug])
                : null,
            'image_url' => $image
                ? asset('storage/'.ltrim($image->path, '/'))
                : asset('images/samples/images.png'),
            'image_alt' => $image?->alt ?: $product->name,
            'eyebrow' => $product->brand?->name ?? 'محصول صنعتی',
            'specs' => array_slice($specs, 0, 2),
            'price' => $product->price_rial !== null
                ? number_format($product->price_rial).' ریال'
                : 'استعلام قیمت',
            'stock' => $available > 0 ? 'موجود در انبار' : 'ناموجود',
            'stock_variant' => $available > 0 ? 'available' : 'unavailable',
            'available' => $available > 0,
        ];
    }
}
