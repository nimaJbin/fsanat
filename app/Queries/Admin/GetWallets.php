<?php

namespace App\Queries\Admin;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetWallets
{
    public function __invoke(): LengthAwarePaginator
    {
        return $this->withBalance()
            ->latest()
            ->paginate(20);
    }

    public function find(int $id): User
    {
        return $this->withBalance()->findOrFail($id);
    }

    public function transactions(int $userId): LengthAwarePaginator
    {
        return WalletTransaction::query()
            ->where('user_id', $userId)
            ->with('actor:id,name')
            ->latest()
            ->paginate(20);
    }

    private function withBalance(): \Illuminate\Database\Eloquent\Builder
    {
        return User::query()
            ->select('users.*')
            ->selectSub(
                WalletTransaction::query()
                    ->selectRaw("COALESCE(SUM(CASE WHEN direction = 'credit' THEN amount_rial ELSE -amount_rial END), 0)")
                    ->whereColumn('wallet_transactions.user_id', 'users.id'),
                'wallet_balance_rial'
            );
    }
}
