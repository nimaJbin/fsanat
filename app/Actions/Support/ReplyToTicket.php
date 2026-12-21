<?php

namespace App\Actions\Support;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReplyToTicket
{
    /** @param array{body: string} $data */
    public function __invoke(array $data, Ticket $ticket, ?User $sender = null): Ticket
    {
        $sender ??= auth()->user();

        return DB::transaction(function () use ($data, $ticket, $sender): Ticket {
            $ticket->messages()->create([
                'sender_id' => $sender->id,
                'body' => $data['body'],
            ]);

            if ($sender->isStaff()) {
                if ($ticket->status !== Ticket::STATUS_CLOSED) {
                    $ticket->status = Ticket::STATUS_ANSWERED;
                }
            } elseif ($ticket->status !== Ticket::STATUS_OPEN) {
                $ticket->status = Ticket::STATUS_OPEN;
            }

            $ticket->save();

            return $ticket->load(['user:id,name', 'messages.sender:id,name']);
        });
    }
}
