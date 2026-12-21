<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

/**
 * Authorizes staff management of shipments.
 *
 * Admin controllers invoke it directly so the feature works without provider
 * registration changes owned by another workstream.
 */
class ShippingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Shipment $shipment): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Shipment $shipment): bool
    {
        return $this->viewAny($user);
    }
}
