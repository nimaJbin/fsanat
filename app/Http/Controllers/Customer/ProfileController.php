<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Auth\UpdateCustomerProfile;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\UpdateProfileRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('customer.profile.edit', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request, UpdateCustomerProfile $updateCustomerProfile): RedirectResponse
    {
        $updateCustomerProfile($request->validated(), $request->user());

        return to_route('customer.profile.edit')->with('success', 'اطلاعات حساب بهروزرسانی شد.');
    }
}
