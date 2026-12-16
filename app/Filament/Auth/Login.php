<?php

namespace App\Filament\Auth;

use App\Actions\Auth\AttemptLoginAction;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();

        try {
            $user = app(AttemptLoginAction::class)->execute(
                email: (string) ($data['email'] ?? ''),
                password: (string) ($data['password'] ?? ''),
                remember: (bool) ($data['remember'] ?? false),
                request: request(),
            );
        } catch (ValidationException $e) {
            $message = collect($e->errors())->flatten()->first()
                ?? config('marketplace.auth.invalid_credentials_message');

            throw ValidationException::withMessages([
                'data.email' => $message,
            ]);
        }

        if (! $user->canAccessPanel(Filament::getCurrentOrDefaultPanel())) {
            Auth::logout();

            throw ValidationException::withMessages([
                'data.email' => 'Akun Anda tidak memiliki izin untuk mengakses panel ini.',
            ]);
        }

        return app(LoginResponse::class);
    }
}
