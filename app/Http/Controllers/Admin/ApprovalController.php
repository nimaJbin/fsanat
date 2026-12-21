<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Approval\DecideApproval;
use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApprovalDecisionRequest;
use App\Models\Order;
use App\Queries\Admin\GetApprovals;
use App\Queries\Admin\GetOrder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ApprovalController extends Controller
{
    public function index(GetApprovals $getApprovals): View
    {
        $this->authorize('viewAny', Order::class);

        return view('admin.approvals.index', ['orders' => $getApprovals()]);
    }

    public function show(int $order, GetOrder $getOrder): View
    {
        $model = $getOrder($order);
        $this->authorize('view', $model);

        return view('admin.approvals.show', ['order' => $model]);
    }

    public function update(
        ApprovalDecisionRequest $request,
        int $order,
        DecideApproval $decideApproval,
        GetOrder $getOrder,
    ): RedirectResponse {
        $model = $getOrder($order);
        $this->authorize('update', $model);

        /** @var \App\Models\User|null $actor */
        $actor = $request->user();
        $decideApproval(ApprovalStatus::from($request->validated('decision')), $model, $actor);

        return to_route('admin.approvals.show', $model)->with('success', 'تصمیم تأیید ثبت شد.');
    }
}
