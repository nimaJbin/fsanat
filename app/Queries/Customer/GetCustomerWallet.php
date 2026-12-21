<?php

namespace App\Queries\Customer;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetCustomerWallet
{
    /** @return array{balance: int, transactions: LengthAwarePaginator} */
    public function __invoke(User $user): array
    {
        return [
            'balance' => WalletTransaction::balanceFor($user->id),
            'transactions' => WalletTransaction::query()
                ->where('user_id', $user->id)
                ->with('actor:id,name')
                ->latest()
                ->paginate(10),
        ];
    }
}
