<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AttemptLoginAction
{
    public function __construct(
        protected AuditLogService $auditLog,
    ) {}

    /**
     * @throws ValidationException
     */
    public function execute(string $email, string $password, bool $remember = false, ?Request $request = null): User
    {
        $normalizedEmail = mb_strtolower(trim($email));
        $user = User::whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        $maxAttempts = (int) config('marketplace.auth.max_failed_attempts', 3);
        $lockedMessage = (string) config('marketplace.auth.locked_message', 'Akun terkunci. Hubungi admin desa untuk membuka akses.');
        $invalidMessage = (string) config('marketplace.auth.invalid_credentials_message', 'Email atau kata sandi tidak sesuai.');

        if ($user && $user->is_locked) {
            $this->auditLog->record('login_blocked_locked', $user, null, [
                'email' => $normalizedEmail,
            ], $request);

            throw ValidationException::withMessages([
                'email' => $lockedMessage,
            ]);
        }

        if (! $user || ! Hash::check($password, $user->password)) {
            if ($user) {
                $newCount = $user->failed_login_count + 1;
                $shouldLock = $newCount >= $maxAttempts;

                $user->forceFill([
                    'failed_login_count' => $newCount,
                    'is_locked' => $shouldLock,
                    'locked_at' => $shouldLock ? now() : $user->locked_at,
                ])->save();

                $this->auditLog->record('login_failed', $user, null, [
                    'email' => $normalizedEmail,
                    'failed_login_count' => $newCount,
                ], $request);

                if ($shouldLock) {
                    $this->auditLog->record('account_locked', $user, null, [
                        'reason' => 'max_failed_attempts_reached',
                        'failed_login_count' => $newCount,
                    ], $request);

                    throw ValidationException::withMessages([
                        'email' => $lockedMessage,
                    ]);
                }
            } else {
                $this->auditLog->record('login_failed', null, null, [
                    'email' => $normalizedEmail,
                ], $request);
            }

            throw ValidationException::withMessages([
                'email' => $invalidMessage,
            ]);
        }

        $user->forceFill([
            'failed_login_count' => 0,
        ])->save();

        Auth::login($user, $remember);

        if ($request && $request->hasSession()) {
            $request->session()->regenerate();
        }

        $this->auditLog->record('login_success', $user, $user, [
            'email' => $normalizedEmail,
        ], $request);

        return $user;
    }
}
