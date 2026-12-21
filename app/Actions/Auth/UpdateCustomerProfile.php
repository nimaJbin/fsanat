<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class UpdateCustomerProfile
{
    /** @param array{name: string, phone: string} $data */
    public function __invoke(array $data, User $user): User
    {
        return DB::transaction(function () use ($data, $user): User {
            $user->fill(['name' => $data['name']])->save();

            $profile = $user->customerProfile()->firstOrNew([]);
            $profile->phone = $data['phone'];
            $profile->save();

            return $user->load('customerProfile');
        });
    }
}
