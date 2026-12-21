<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportBatch extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'categories_file',
        'inventory_file',
        'status',
        'categories_count',
        'products_count',
        'preview',
    ];

    protected function casts(): array
    {
        return [
            'categories_count' => 'integer',
            'products_count' => 'integer',
            'preview' => 'array',
        ];
    }
}
