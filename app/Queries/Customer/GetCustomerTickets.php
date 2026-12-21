<?php

namespace App\Queries\Customer;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetCustomerTickets
{
    public function __invoke(User $user): LengthAwarePaginator
    {
        return Ticket::query()
            ->where('user_id', $user->id)
            ->with('user:id,name')
            ->latest('updated_at')
            ->paginate(10);
    }

    public function findForUser(int $ticketId, User $user): Ticket
    {
        return Ticket::query()
            ->where('user_id', $user->id)
            ->with(['user:id,name', 'messages.sender:id,name'])
            ->findOrFail($ticketId);
    }
}
