<?php

namespace App\Queries\Admin;

use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetTickets
{
    public function __invoke(?string $status = null): LengthAwarePaginator
    {
        return Ticket::query()
            ->with('user:id,name')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('updated_at')
            ->paginate(20);
    }

    public function find(int $ticketId): Ticket
    {
        return Ticket::query()
            ->with(['user:id,name', 'messages.sender:id,name'])
            ->findOrFail($ticketId);
    }
}
