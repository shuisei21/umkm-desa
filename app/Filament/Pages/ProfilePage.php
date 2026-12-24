<?php

namespace App\Filament\Pages;

use App\Services\AvatarService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;

class ProfilePage extends Page
{
    use WithFileUploads;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationLabel = 'Profil Saya';

    protected static ?string $title = 'Profil & Foto Akun';

    protected static ?string $slug = 'profile';

    protected static ?int $navigationSort = 99;

    protected string $view = 'filament.pages.profile-page';

    public $photo = null;

    public string $name = '';

    public string $phone = '';

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = (string) ($user?->name ?? '');
        $this->phone = (string) ($user?->phone ?? '');
    }

    public function updatedPhoto(): void
    {
        $this->validate([
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.image' => 'Berkas harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }

    public function savePhoto(AvatarService $avatarService): void
    {
        $this->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.required' => 'Pilih foto terlebih dahulu.',
            'photo.image' => 'Berkas harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $avatarService->updateAvatar(Auth::user(), $this->photo);
        $this->photo = null;

        Notification::make()
            ->title('Foto profil berhasil diperbarui')
            ->success()
            ->send();

        $this->redirect(static::getUrl());
    }

    public function cancelPhoto(): void
    {
        $this->photo = null;
        $this->resetValidation('photo');
    }

    public function deletePhoto(AvatarService $avatarService): void
    {
        $avatarService->deleteAvatar(Auth::user());
        $this->photo = null;

        Notification::make()
            ->title('Foto profil telah dihapus')
            ->success()
            ->send();

        $this->redirect(static::getUrl());
    }

    public function saveProfile(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
        ]);

        Auth::user()->update($validated);

        Notification::make()
            ->title('Informasi profil berhasil disimpan')
            ->success()
            ->send();
    }

    protected function getViewData(): array
    {
        return [
            'user' => Auth::user()->fresh(),
        ];
    }
}
