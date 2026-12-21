<?php

namespace App\Actions\Support;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateTicket
{
    /** @param array{subject: string, body: string} $data */
    public function __invoke(array $data, User $user): Ticket
    {
        return DB::transaction(function () use ($data, $user): Ticket {
            $ticket = Ticket::query()->create([
                'user_id' => $user->id,
                'subject' => $data['subject'],
                'status' => Ticket::STATUS_OPEN,
            ]);

            $ticket->messages()->create([
                'sender_id' => $user->id,
                'body' => $data['body'],
            ]);

            return $ticket->load(['user:id,name', 'messages.sender:id,name']);
        });
    }
}
