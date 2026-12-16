<?php

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Login;

class HandleSuccessfulLogin
{
    public function handle(Login $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        if ($event->user->failed_login_count > 0) {
            $event->user->forceFill([
                'failed_login_count' => 0,
            ])->save();
        }
    }
}
