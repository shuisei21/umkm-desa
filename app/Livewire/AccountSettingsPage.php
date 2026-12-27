<?php

namespace App\Livewire;

use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Akun & Alamat Saya')]
class AccountSettingsPage extends Component
{
    public string $name = '';

    public string $phone = '';

    public string $address = '';

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = (string) ($user?->name ?? '');
        $this->phone = (string) ($user?->phone ?? '');
        $this->address = (string) ($user?->address ?? '');
    }

    public function saveProfile(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
        ]);

        Auth::user()->forceFill([
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'address' => filled($validated['address'] ?? null) ? trim((string) $validated['address']) : null,
        ])->save();

        session()->flash('profile_success', 'Profil dan alamat pengiriman berhasil disimpan.');
    }

    public function updatePassword(AuditLogService $auditLog): void
    {
        $validated = $this->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        $user = Auth::user();
        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        $auditLog->record(
            event: 'password_changed_by_user',
            user: $user,
            actor: $user,
            metadata: ['source' => 'account_settings'],
        );

        $this->reset(['current_password', 'password', 'password_confirmation']);

        session()->flash('password_success', 'Kata sandi berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.account-settings-page', [
            'user' => Auth::user(),
        ]);
    }
}
