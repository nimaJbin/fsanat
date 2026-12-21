<?php

namespace App\Services\Cart;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Contracts\Session\Session;

class Cart
{
    private const KEY = 'storefront.cart';

    private const MAX_QUANTITY = 20;

    public function __construct(private readonly Session $session) {}

    /** @return array<int, array<string, mixed>> */
    public function items(): array
    {
        $raw = $this->session->get(self::KEY, []);

        if (! is_array($raw) || $raw === []) {
            return [];
        }

        $products = Product::query()
            ->whereIn('id', array_keys($raw))
            ->where('status', ProductStatus::Active)
            ->with('inventory:product_id,quantity_on_hand,quantity_reserved')
            ->get()
            ->keyBy('id');

        $items = [];
        foreach ($raw as $id => $quantity) {
            $product = $products->get((int) $id);
            if (! $product) {
                continue;
            }

            $quantity = max(1, min((int) $quantity, self::MAX_QUANTITY));
            $available = max(0, ($product->inventory?->quantity_on_hand ?? 0) - ($product->inventory?->quantity_reserved ?? 0));
            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'unit_price_rial' => $product->price_rial,
                'line_total_rial' => $product->price_rial !== null ? $product->price_rial * $quantity : 0,
                'available' => $available,
            ];
        }

        return $items;
    }

    public function add(Product $product, int $quantity = 1): bool
    {
        $available = max(0, ($product->inventory?->quantity_on_hand ?? 0) - ($product->inventory?->quantity_reserved ?? 0));
        if ($available < 1 || $quantity < 1) {
            return false;
        }

        $cart = $this->session->get(self::KEY, []);
        $cart = is_array($cart) ? $cart : [];
        $current = (int) ($cart[$product->id] ?? 0);
        $cart[$product->id] = min($current + $quantity, min($available, self::MAX_QUANTITY));
        $this->session->put(self::KEY, $cart);

        return true;
    }

    public function remove(int $productId): void
    {
        $cart = $this->session->get(self::KEY, []);
        if (! is_array($cart)) {
            $this->clear();

            return;
        }

        unset($cart[$productId]);
        if ($cart === []) {
            $this->clear();

            return;
        }

        $this->session->put(self::KEY, $cart);
    }

    public function count(): int
    {
        $cart = $this->session->get(self::KEY, []);

        return is_array($cart) ? array_sum(array_map('intval', $cart)) : 0;
    }

    public function isEmpty(): bool
    {
        return $this->items() === [];
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
    }
}
