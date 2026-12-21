<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Auth\LoginCustomer;
use App\Actions\Auth\LogoutCustomer;
use App\Actions\Auth\RegisterCustomer;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CustomerLoginRequest;
use App\Http\Requests\Customer\RegisterCustomerRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('customer.auth.login');
    }

    public function login(CustomerLoginRequest $request, LoginCustomer $loginCustomer): RedirectResponse
    {
        $loginCustomer($request);

        return redirect()->intended(route('customer.orders.index', absolute: false));
    }

    public function showRegister(): View
    {
        return view('customer.auth.register');
    }

    public function register(RegisterCustomerRequest $request, RegisterCustomer $registerCustomer): RedirectResponse
    {
        $registerCustomer($request->validated(), $request);

        return redirect()->route('customer.orders.index')->with('success', 'حساب مشتری ایجاد شد.');
    }

    public function logout(Request $request, LogoutCustomer $logoutCustomer): RedirectResponse
    {
        $logoutCustomer($request);

        return redirect()->route('home');
    }
}
