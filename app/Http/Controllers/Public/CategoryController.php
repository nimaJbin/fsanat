<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Queries\Storefront\GetProducts;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CategoryController extends Controller
{
    public function show(int $id, string $slug, GetProducts $getProducts): View
    {
        $activeCategories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'parent_id', 'name', 'slug']);

        $category = $activeCategories->firstWhere('id', $id);

        if (! $category || $category->slug !== $slug) {
            throw new NotFoundHttpException('دسته‌بندی یافت نشد.');
        }

        $category->load([
            'children' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('name'),
        ]);

        $products = $getProducts(categoryId: $id);

        return view('public.categories.show', [
            'category' => $category,
            'products' => $products,
            'breadcrumbs' => $this->buildBreadcrumbs($id, $activeCategories),
        ]);
    }

    /** @param Collection<int, Category> $categories */
    private function buildBreadcrumbs(int $categoryId, Collection $categories): array
    {
        $byId = $categories->keyBy('id');
        $breadcrumbs = [];
        $visited = [];
        $current = $byId->get($categoryId);

        while ($current && ! isset($visited[$current->id])) {
            $visited[$current->id] = true;
            array_unshift($breadcrumbs, [
                'name' => $current->name,
                'url' => route('categories.show', ['id' => $current->id, 'slug' => $current->slug]),
            ]);
            $current = $current->parent_id ? $byId->get($current->parent_id) : null;
        }

        if ($breadcrumbs !== []) {
            $breadcrumbs[array_key_last($breadcrumbs)]['url'] = null;
        }

        return $breadcrumbs;
    }
}
