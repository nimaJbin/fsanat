<?php

namespace App\Queries\Admin;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class GetProducts
{
    private const SORT_COLUMNS = [
        'name' => 'products.name',
        'sku' => 'products.sku',
        'price_rial' => 'products.price_rial',
        'stock_available' => 'stock_available',
        'status' => 'products.status',
    ];

    public function __invoke(array $filters = []): LengthAwarePaginator
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $status = $filters['status'] ?? null;
        $sort = (string) ($filters['sort'] ?? '');
        $direction = ($filters['dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $column = self::SORT_COLUMNS[$sort] ?? 'products.created_at';

        $query = Product::query()
            ->with(['brand:id,name', 'inventory:product_id,quantity_on_hand,quantity_reserved'])
            ->leftJoin('inventories', 'inventories.product_id', '=', 'products.id')
            ->select('products.*')
            ->addSelect(DB::raw('(COALESCE(inventories.quantity_on_hand, 0) - COALESCE(inventories.quantity_reserved, 0)) as stock_available'));

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like): void {
                $builder->where('products.name', 'like', $like)
                    ->orWhere('products.sku', 'like', $like)
                    ->orWhere('products.description', 'like', $like);
            });
        }

        if (is_string($status) && ProductStatus::tryFrom($status) !== null) {
            $query->where('products.status', $status);
        }

        $query->orderBy($column, $direction);

        if ($column !== 'products.created_at') {
            $query->orderByDesc('products.created_at');
        }

        return $query->paginate(20)->withQueryString();
    }
}
