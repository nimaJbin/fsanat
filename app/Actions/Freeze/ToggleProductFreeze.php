<?php

namespace App\Actions\Freeze;

use App\Actions\Audit\RecordAudit;
use App\Enums\ProductStatus;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ToggleProductFreeze
{
    public function __construct(
        private readonly RecordAudit $recordAudit,
    ) {}

    public function __invoke(Product $product, ?User $actor = null): Product
    {
        return DB::transaction(function () use ($product, $actor): Product {
            $previous = $product->status;

            $next = match ($previous) {
                ProductStatus::Active => ProductStatus::Frozen,
                ProductStatus::Frozen => ProductStatus::Active,
                default => throw ValidationException::withMessages([
                    'status' => 'فقط محصولات فعال یا متوقف قابل تغییر وضعیت هستند.',
                ]),
            };

            $product->status = $next;
            $product->save();

            ($this->recordAudit)(
                action: $next === ProductStatus::Frozen ? 'product.frozen' : 'product.unfrozen',
                subjectType: Product::class,
                subjectId: $product->id,
                context: [
                    'sku' => $product->sku,
                    'from' => $previous->value,
                    'to' => $next->value,
                ],
                actor: $actor,
            );

            return $product;
        });
    }
}
