<?php

namespace App\Support;

use App\Models\ActivityLog;

class Activity
{
    public static function log(string $action, string $entity, int|string|null $entityId = null, array $detail = []): void
    {
        $user = auth()->user();

        ActivityLog::create([
            'actor_id' => $user?->id,
            'actor_role' => $user?->role?->value ?? '',
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'detail' => $detail === [] ? null : $detail,
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ]);
    }
}
