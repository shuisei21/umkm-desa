<?php

namespace App\Listeners;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Auth\Events\Failed;

class HandleFailedLogin
{
    public function __construct(
        protected AuditLogService $auditLog,
    ) {}

    public function handle(Failed $event): void
    {
        $user = $event->user instanceof User ? $event->user : null;
        if (! $user) {
            return;
        }

        if ($user->is_locked) {
            return;
        }

        $maxAttempts = (int) config('marketplace.auth.max_failed_attempts', 3);
        $newCount = $user->failed_login_count + 1;
        $shouldLock = $newCount >= $maxAttempts;

        $user->forceFill([
            'failed_login_count' => $newCount,
            'is_locked' => $shouldLock,
            'locked_at' => $shouldLock ? now() : $user->locked_at,
        ])->save();

        $this->auditLog->record('login_failed', $user, null, [
            'guard' => $event->guard,
            'failed_login_count' => $newCount,
        ]);

        if ($shouldLock) {
            $this->auditLog->record('account_locked', $user, null, [
                'guard' => $event->guard,
                'failed_login_count' => $newCount,
            ]);
        }
    }
}
