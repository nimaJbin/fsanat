<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Finance\AdjustWallet;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdjustWalletRequest;
use App\Policies\WalletPolicy;
use App\Queries\Admin\GetWallets;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(Request $request, GetWallets $getWallets): View
    {
        $this->authorizeStaff($request);

        return view('admin.wallets.index', ['users' => $getWallets()]);
    }

    public function show(Request $request, int $user, GetWallets $getWallets): View
    {
        $target = $getWallets->find($user);
        $this->authorizeStaff($request, fn ($actor) => app(WalletPolicy::class)->view($actor, $target));

        return view('admin.wallets.show', [
            'user' => $target,
            'transactions' => $getWallets->transactions($target->id),
        ]);
    }

    public function adjust(
        AdjustWalletRequest $request,
        int $user,
        AdjustWallet $adjustWallet,
        GetWallets $getWallets
    ): RedirectResponse {
        $target = $getWallets->find($user);
        $this->authorizeStaff($request, fn ($actor) => app(WalletPolicy::class)->adjust($actor, $target));

        $adjustWallet($request->validated(), $target, $request->user());

        return to_route('admin.wallets.show', $target)->with('success', 'تراکنش کیف پول ثبت شد.');
    }

    /** @param null|callable(\App\Models\User): bool $check */
    private function authorizeStaff(Request $request, ?callable $check = null): void
    {
        $actor = $request->user();

        abort_unless(
            $actor !== null && app(WalletPolicy::class)->viewAny($actor) && ($check === null || $check($actor)),
            403
        );
    }
}
