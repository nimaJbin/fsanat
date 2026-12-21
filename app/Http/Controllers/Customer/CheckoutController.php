<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Orders\PlaceOrder;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CheckoutRequest;
use App\Queries\Customer\GetCustomerOrder;
use App\Queries\Customer\GetCustomerOrders;
use App\Queries\Customer\ProfileCompletion;
use App\Services\Cart\Cart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CheckoutController extends Controller
{
    public function index(Cart $cart, ProfileCompletion $profileCompletion): View|RedirectResponse
    {
        if (! $profileCompletion->isComplete(request()->user())) {
            return to_route('customer.profile.edit')
                ->with('warning', 'برای ثبت سفارش، نام و شمارهٔ تماس خود را تکمیل کنید.');
        }

        return view('customer.checkout.index', ['items' => $cart->items()]);
    }

    public function store(CheckoutRequest $request, PlaceOrder $placeOrder, ProfileCompletion $profileCompletion): RedirectResponse
    {
        if (! $profileCompletion->isComplete($request->user())) {
            return to_route('customer.profile.edit')
                ->with('warning', 'برای ثبت سفارش، نام و شمارهٔ تماس خود را تکمیل کنید.');
        }

        $result = $placeOrder($request->validated(), $request->user());

        if ($result['initiation']->redirectUrl !== null) {
            return redirect()->away($result['initiation']->redirectUrl);
        }

        return redirect()->route('customer.orders.show', $result['order'])
            ->with('success', 'سفارش ثبت شد و در انتظار تأیید پرداخت است.');
    }

    public function orders(GetCustomerOrders $getCustomerOrders): View
    {
        return view('customer.orders.index', [
            'orders' => $getCustomerOrders(request()->user()),
        ]);
    }

    public function show(int $order, GetCustomerOrder $getCustomerOrder): View
    {
        return view('customer.orders.show', [
            'order' => $getCustomerOrder($order, request()->user()->id),
        ]);
    }
}
