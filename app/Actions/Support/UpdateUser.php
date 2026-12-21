<?php

namespace App\Actions\Support;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class UpdateUser
{
    /** @param array{role: string, is_active: bool} $data */
    public function __invoke(array $data, User $user, ?User $actor = null): User
    {
        $actor ??= auth()->user();
        $role = UserRole::from($data['role']);
        $isActive = (bool) $data['is_active'];

        if ($this->isLastActiveOwner($user) && ($role !== UserRole::Owner || ! $isActive)) {
            throw ValidationException::withMessages([
                'role' => 'آخرین مالک فعال را نمی‌توان غیرفعال کرد یا نقش آن را تغییر داد.',
            ]);
        }

        $user->fill([
            'role' => $role,
            'is_active' => $isActive,
        ])->save();

        return $user->refresh();
    }

    private function isLastActiveOwner(User $user): bool
    {
        if ($user->role !== UserRole::Owner || ! $user->is_active) {
            return false;
        }

        return User::query()
            ->where('role', UserRole::Owner->value)
            ->where('is_active', true)
            ->count() === 1;
    }
}
