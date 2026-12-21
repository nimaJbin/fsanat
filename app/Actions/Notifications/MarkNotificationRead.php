<?php

namespace App\Actions\Notifications;

use App\Actions\Audit\RecordAudit;
use App\Models\AppNotification;
use App\Models\User;

class MarkNotificationRead
{
    public function __construct(
        private readonly RecordAudit $recordAudit,
    ) {}

    public function __invoke(AppNotification $notification, ?User $actor = null): AppNotification
    {
        if ($notification->isRead()) {
            return $notification;
        }

        $notification->read_at = now();
        $notification->save();

        ($this->recordAudit)(
            action: 'notification.read',
            subjectType: AppNotification::class,
            subjectId: $notification->id,
            context: ['type' => $notification->type],
            actor: $actor,
        );

        return $notification;
    }
}
