<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Support\CreateTicket;
use App\Actions\Support\ReplyToTicket;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreTicketRequest;
use App\Http\Requests\Customer\TicketReplyRequest;
use App\Models\Ticket;
use App\Queries\Customer\GetCustomerTickets;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request, GetCustomerTickets $getCustomerTickets): View
    {
        $this->authorize('viewAny', Ticket::class);

        return view('customer.tickets.index', [
            'tickets' => $getCustomerTickets($request->user()),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Ticket::class);

        return view('customer.tickets.create');
    }

    public function store(StoreTicketRequest $request, CreateTicket $createTicket): RedirectResponse
    {
        $this->authorize('create', Ticket::class);
        $ticket = $createTicket($request->validated(), $request->user());

        return to_route('customer.tickets.show', $ticket)->with('success', 'تیکت شما ثبت شد.');
    }

    public function show(int $ticket, Request $request, GetCustomerTickets $getCustomerTickets): View
    {
        $model = $getCustomerTickets->findForUser($ticket, $request->user());
        $this->authorize('view', $model);

        return view('customer.tickets.show', ['ticket' => $model]);
    }

    public function reply(
        TicketReplyRequest $request,
        int $ticket,
        GetCustomerTickets $getCustomerTickets,
        ReplyToTicket $replyToTicket
    ): RedirectResponse {
        $model = $getCustomerTickets->findForUser($ticket, $request->user());
        $this->authorize('reply', $model);
        $replyToTicket($request->validated(), $model, $request->user());

        return to_route('customer.tickets.show', $model)->with('success', 'پاسخ شما ثبت شد.');
    }
}
