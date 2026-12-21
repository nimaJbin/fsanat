<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    /**
     * Wallet history is append-only: rows are never updated and carry no updated_at.
     */
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'direction', 'amount_rial', 'balance_after_rial', 'note', 'actor_id',
    ];

    protected function casts(): array
    {
        return [
            'amount_rial' => 'integer',
            'balance_after_rial' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function scopeCredits(Builder $query): Builder
    {
        return $query->where('direction', 'credit');
    }

    public function scopeDebits(Builder $query): Builder
    {
        return $query->where('direction', 'debit');
    }

    /**
     * Balance is always derived from the append-only history (credits minus debits).
     */
    public static function balanceFor(int $userId): int
    {
        return (int) static::query()
            ->where('user_id', $userId)
            ->selectRaw("COALESCE(SUM(CASE WHEN direction = 'credit' THEN amount_rial ELSE -amount_rial END), 0) AS balance")
            ->value('balance');
    }
}
