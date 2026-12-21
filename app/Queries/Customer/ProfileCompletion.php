<?php

namespace App\Queries\Customer;

use App\Models\User;

class ProfileCompletion
{
    /**
     * Checkout requires a completed profile (name plus phone number).
     */
    public function isComplete(User $user): bool
    {
        $phone = $user->customerProfile?->phone;

        return filled($user->name) && filled($phone);
    }
}
