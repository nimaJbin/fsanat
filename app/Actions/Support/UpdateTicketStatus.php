<?php

namespace App\Actions\Support;

use App\Models\Ticket;

class UpdateTicketStatus
{
    /** @param array{status: string} $data */
    public function __invoke(array $data, Ticket $ticket): Ticket
    {
        $ticket->status = $data['status'];
        $ticket->save();

        return $ticket->load(['user:id,name', 'messages.sender:id,name']);
    }
}
