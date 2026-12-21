<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Freeze\ToggleProductFreeze;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductFreezeController extends Controller
{
    public function update(
        Request $request,
        Product $product,
        ToggleProductFreeze $toggleProductFreeze,
    ): RedirectResponse {
        /** @var \App\Models\User|null $actor */
        $actor = $request->user();
        $toggleProductFreeze($product, $actor);

        return back()->with('success', 'وضعیت انجماد محصول بهروزرسانی شد.');
    }
}
