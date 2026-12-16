<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Hash;

class UnlockUserAction
{
    public function __construct(
        protected AuditLogService $auditLog,
    ) {}

    public function execute(User $user, ?User $actor = null, ?string $newPassword = null, string $source = 'admin_panel'): User
    {
        $updates = [
            'failed_login_count' => 0,
            'is_locked' => false,
            'locked_at' => null,
        ];

        if ($newPassword !== null && $newPassword !== '') {
            $updates['password'] = Hash::make($newPassword);
        }

        $user->forceFill($updates)->save();

        $this->auditLog->record('account_unlocked', $user, $actor, [
            'source' => $source,
            'password_reset' => $newPassword !== null && $newPassword !== '',
        ]);

        if ($newPassword !== null && $newPassword !== '') {
            $this->auditLog->record('password_reset_by_admin', $user, $actor, [
                'source' => $source,
            ]);
        }

        return $user->refresh();
    }
}
