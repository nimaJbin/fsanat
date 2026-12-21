<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Support\ReplyToTicket;
use App\Actions\Support\UpdateTicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TicketReplyRequest;
use App\Http\Requests\Admin\TicketStatusRequest;
use App\Models\Ticket;
use App\Queries\Admin\GetTickets;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class TicketController extends Controller
{
    public function index(GetTickets $getTickets): View
    {
        $this->authorize('viewAny', Ticket::class);

        $status = request()->query('status');

        return view('admin.tickets.index', [
            'tickets' => $getTickets(is_string($status) ? $status : null),
        ]);
    }

    public function show(int $ticket, GetTickets $getTickets): View
    {
        $model = $getTickets->find($ticket);
        $this->authorize('view', $model);

        return view('admin.tickets.show', ['ticket' => $model]);
    }

    public function update(
        TicketStatusRequest $request,
        int $ticket,
        GetTickets $getTickets,
        UpdateTicketStatus $updateTicketStatus
    ): RedirectResponse {
        $model = $getTickets->find($ticket);
        $this->authorize('update', $model);
        $updated = $updateTicketStatus($request->validated(), $model);

        return to_route('admin.tickets.show', $updated)->with('success', 'وضعیت تیکت بهروزرسانی شد.');
    }

    public function reply(
        TicketReplyRequest $request,
        int $ticket,
        GetTickets $getTickets,
        ReplyToTicket $replyToTicket
    ): RedirectResponse {
        $model = $getTickets->find($ticket);
        $this->authorize('reply', $model);
        $replyToTicket($request->validated(), $model, $request->user());

        return to_route('admin.tickets.show', $model)->with('success', 'پاسخ تیکت ثبت شد.');
    }
}
