<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Support\UpdateUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Queries\Admin\GetAdminUsers;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function index(GetAdminUsers $getAdminUsers): View
    {
        return view('admin.users.index', ['users' => $getAdminUsers()]);
    }

    public function update(UpdateUserRequest $request, User $user, UpdateUser $updateUser): RedirectResponse
    {
        $updateUser($request->validated(), $user, $request->user());

        return to_route('admin.users.index')->with('success', 'کاربر بهروزرسانی شد.');
    }
}
