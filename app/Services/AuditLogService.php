<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogService
{
    public function record(
        string $event,
        ?User $user = null,
        ?User $actor = null,
        array $metadata = [],
        ?Request $request = null,
    ): AuditLog {
        $req = $request ?? request();

        return AuditLog::create([
            'user_id' => $user?->id,
            'actor_id' => $actor?->id,
            'event' => $event,
            'ip_address' => $req?->ip(),
            'user_agent' => $req?->userAgent(),
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }
}
