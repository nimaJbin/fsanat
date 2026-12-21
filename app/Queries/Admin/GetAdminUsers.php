<?php

namespace App\Queries\Admin;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAdminUsers
{
    public function __invoke(): LengthAwarePaginator
    {
        return User::query()
            ->select('id', 'name', 'username', 'email', 'role', 'is_active')
            ->orderBy('id')
            ->paginate(20);
    }
}
