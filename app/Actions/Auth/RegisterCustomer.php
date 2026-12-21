<?php

namespace App\Actions\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterCustomer
{
    public function __invoke(array $data, Request $request): User
    {
        return DB::transaction(function () use ($data, $request): User {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => UserRole::Customer,
                'is_active' => true,
            ]);

            if (! empty($data['phone'])) {
                $user->customerProfile()->create(['phone' => $data['phone']]);
            }

            Auth::login($user);
            $request->session()->regenerate();

            return $user;
        });
    }
}
