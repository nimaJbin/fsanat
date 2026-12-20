<?php

namespace App\Queries\Storefront;

use App\Models\Brand;
use App\Models\Category;

class GetStorefrontFilters
{
    /** @return array{categories: array<int, string>, brands: array<int, string>} */
    public function __invoke(): array
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'parent_id', 'name']);

        $children = [];
        foreach ($categories as $category) {
            $children[$category->parent_id ?? 0][] = $category;
        }

        $options = [];
        $visited = [];
        $walk = function (int $parentId, int $depth) use (&$walk, &$options, &$visited, $children): void {
            foreach ($children[$parentId] ?? [] as $category) {
                if (isset($visited[$category->id])) {
                    continue;
                }
                $visited[$category->id] = true;
                $options[$category->id] = str_repeat('— ', $depth).$category->name;
                $walk($category->id, $depth + 1);
            }
        };
        $walk(0, 0);

        return [
            'categories' => $options,
            'brands' => Brand::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->pluck('name', 'id')
                ->all(),
        ];
    }
}
