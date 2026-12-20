<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Queries\Storefront\GetProductDetail;
use App\Queries\Storefront\GetProducts;
use App\Queries\Storefront\GetStorefrontFilters;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProductController extends Controller
{
    public function index(Request $request, GetProducts $getProducts, GetStorefrontFilters $getStorefrontFilters): View
    {
        $searchInput = $request->query('search');
        $search = is_string($searchInput) && trim($searchInput) !== ''
            ? mb_substr(trim($searchInput), 0, 100)
            : null;
        $categoryInput = $request->query('category');
        $categoryId = is_numeric($categoryInput) && (int) $categoryInput > 0 ? (int) $categoryInput : null;
        $brandInput = $request->query('brand');
        $brandId = is_numeric($brandInput) && (int) $brandInput > 0 ? (int) $brandInput : null;
        $sortInput = $request->query('sort');
        $sort = is_string($sortInput) && $sortInput !== '' ? $sortInput : 'newest';

        $products = $getProducts(
            categoryId: $categoryId,
            search: $search,
            brandId: $brandId,
            sort: $sort
        );
        $filters = $getStorefrontFilters();

        return view('public.products.index', [
            'products' => $products,
            'categories' => $filters['categories'],
            'brands' => $filters['brands'],
            'selectedFilters' => [
                'search' => $search,
                'category' => $categoryId,
                'brand' => $brandId,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(int $id, string $slug, GetProductDetail $getProductDetail): View
    {
        $product = $getProductDetail($id, $slug);

        if (! $product) {
            throw new NotFoundHttpException('محصول یافت نشد.');
        }

        return view('public.products.show', ['product' => $product]);
    }
}
