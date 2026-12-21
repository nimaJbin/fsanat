<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Cart\Cart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Cart $cart): View
    {
        return view('customer.cart.index', [
            'items' => $cart->items(),
            'isEmpty' => $cart->isEmpty(),
        ]);
    }

    public function add(Request $request, Product $product, Cart $cart): RedirectResponse
    {
        $quantity = (int) $request->input('quantity', 1);

        if (! $cart->add($product, $quantity)) {
            return back()->with('error', 'این محصول در حال حاضر قابل افزودن به سبد نیست.');
        }

        return back()->with('success', 'محصول به سبد خرید اضافه شد.');
    }

    public function remove(Product $product, Cart $cart): RedirectResponse
    {
        $cart->remove($product->id);

        return back()->with('success', 'محصول از سبد خرید حذف شد.');
    }
}
