<?php

namespace App\Actions\Audit;

use App\Models\AuditLog;
use App\Models\User;

class RecordAudit
{
    /** @param array<string, mixed> $context */
    public function __invoke(
        string $action,
        string $subjectType,
        int $subjectId,
        array $context = [],
        ?User $actor = null,
    ): AuditLog {
        return AuditLog::create([
            'actor_id' => $actor?->id ?? auth()->id(),
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'context' => $context,
        ]);
    }
}
