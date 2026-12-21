<?php

namespace App\Policies;

use App\Models\User;

/**
 * Authorizes staff access to wallet balances and adjustments.
 *
 * Registered explicitly where Gate integration is available; admin controllers
 * also invoke it directly so the feature works without provider changes.
 */
class WalletPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, User $target): bool
    {
        return $this->viewAny($user);
    }

    public function adjust(User $user, User $target): bool
    {
        return $this->viewAny($user);
    }
}
