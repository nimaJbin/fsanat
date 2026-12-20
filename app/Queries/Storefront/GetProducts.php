<?php

namespace App\Queries\Storefront;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class GetProducts
{
    public function __construct(private readonly ProductCardPresenter $presenter) {}

    public function __invoke(
        ?int $categoryId = null,
        ?string $search = null,
        ?int $brandId = null,
        int $perPage = 12,
        string $sort = 'newest'
    ): LengthAwarePaginator {
        $query = Product::query()
            ->where('status', ProductStatus::Active)
            ->with([
                'brand:id,name',
                'categories' => fn ($query) => $query->where('categories.is_active', true),
                'inventory:product_id,quantity_on_hand,quantity_reserved',
                'images:id,product_id,path,alt,is_default,sort_order',
            ]);

        if ($categoryId !== null) {
            $categories = Category::query()
                ->where('is_active', true)
                ->get(['id', 'parent_id']);

            if (! $categories->contains('id', $categoryId)) {
                $query->whereRaw('1 = 0');
            } else {
                $categoryIds = [$categoryId, ...$this->getDescendantIds($categories, $categoryId)];
                $query->whereHas('categories', function (Builder $categoryQuery) use ($categoryIds): void {
                    $categoryQuery->whereIn('categories.id', $categoryIds)
                        ->where('categories.is_active', true);
                });
            }
        }

        if ($search !== null && $search !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
            $like = '%'.$escaped.'%';

            $query->where(function (Builder $searchQuery) use ($like): void {
                $searchQuery->whereRaw("name LIKE ? ESCAPE '!'", [$like])
                    ->orWhereRaw("sku LIKE ? ESCAPE '!'", [$like])
                    ->orWhereRaw("description LIKE ? ESCAPE '!'", [$like]);
            });
        }

        if ($brandId !== null) {
            $query->where('brand_id', $brandId);
        }

        match ($sort) {
            'oldest' => $query->oldest('published_at')->oldest('id'),
            'price_asc' => $query->orderBy('price_rial')->orderByDesc('id'),
            'price_desc' => $query->orderByDesc('price_rial')->orderByDesc('id'),
            'name_asc' => $query->orderBy('name')->orderBy('id'),
            'name_desc' => $query->orderByDesc('name')->orderBy('id'),
            default => $query->latest('published_at')->latest('id'),
        };

        return $query->paginate($perPage)
            ->withQueryString()
            ->through(fn (Product $product): array => ($this->presenter)($product));
    }

    /** @param Collection<int, Category> $categories */
    private function getDescendantIds(Collection $categories, int $parentId): array
    {
        $childrenByParent = [];
        foreach ($categories as $category) {
            $childrenByParent[$category->parent_id ?? 0][] = $category;
        }

        $ids = [];
        $visited = [$parentId => true];
        $queue = [$parentId];

        while ($queue !== []) {
            $current = array_shift($queue);
            foreach ($childrenByParent[$current] ?? [] as $child) {
                if (isset($visited[$child->id])) {
                    continue;
                }
                $visited[$child->id] = true;
                $ids[] = $child->id;
                $queue[] = $child->id;
            }
        }

        return $ids;
    }
}
