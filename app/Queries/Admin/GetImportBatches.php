<?php

namespace App\Queries\Admin;

use App\Models\ImportBatch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetImportBatches
{
    public function __invoke(): LengthAwarePaginator
    {
        return ImportBatch::query()
            ->latest()
            ->paginate(20);
    }
}
