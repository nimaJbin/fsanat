<?php

namespace App\Actions\Finance;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdjustWallet
{
    public function __construct(private RecordWalletAudit $audit) {}

    public function __invoke(array $data, User $user, ?User $actor = null): WalletTransaction
    {
        $direction = $data['direction'] ?? null;
        $amount = (int) ($data['amount_rial'] ?? 0);
        $actor ??= auth()->user();

        if (! in_array($direction, ['credit', 'debit'], true)) {
            throw ValidationException::withMessages([
                'direction' => 'جهت تراکنش معتبر نیست.',
            ]);
        }

        if ($amount < 1) {
            throw ValidationException::withMessages([
                'amount_rial' => 'مبلغ باید بزرگتر از صفر باشد.',
            ]);
        }

        return DB::transaction(function () use ($direction, $amount, $data, $user, $actor): WalletTransaction {
            // Serialise concurrent adjustments for this user inside the transaction.
            WalletTransaction::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->get();

            $balance = WalletTransaction::balanceFor($user->id);

            if ($direction === 'debit' && $amount > $balance) {
                throw ValidationException::withMessages([
                    'amount_rial' => 'موجودی کیف پول کافی نیست.',
                ]);
            }

            $balanceAfter = $direction === 'credit' ? $balance + $amount : $balance - $amount;

            $transaction = WalletTransaction::query()->create([
                'user_id' => $user->id,
                'direction' => $direction,
                'amount_rial' => $amount,
                'balance_after_rial' => $balanceAfter,
                'note' => $data['note'] ?? null,
                'actor_id' => $actor?->id,
            ]);

            ($this->audit)($user, $direction, $amount, $balanceAfter, $actor);

            return $transaction;
        });
    }
}
