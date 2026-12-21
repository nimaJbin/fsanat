<?php

namespace App\Queries\Admin;

use App\Models\AuditLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAuditLogs
{
    public function __invoke(): LengthAwarePaginator
    {
        return AuditLog::query()
            ->with('actor:id,name')
            ->latest()
            ->paginate(20);
    }
}
