<?php

namespace App\Livewire;

use App\Services\AvatarService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Profil Saya')]
class ProfilePage extends Component
{
    use WithFileUploads;

    public $photo = null;

    public string $name = '';

    public string $phone = '';

    public string $address = '';

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = (string) ($user?->name ?? '');
        $this->phone = (string) ($user?->phone ?? '');
        $this->address = (string) ($user?->address ?? '');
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

        $user = Auth::user();
        $avatarService->updateAvatar($user, $this->photo);
        $this->photo = null;

        session()->flash('success', 'Foto profil berhasil diperbarui.');
        $this->redirectRoute('profile');
    }

    public function cancelPhoto(): void
    {
        $this->photo = null;
        $this->resetValidation('photo');
    }

    public function deletePhoto(AvatarService $avatarService): void
    {
        $user = Auth::user();
        $avatarService->deleteAvatar($user);
        $this->photo = null;

        session()->flash('success', 'Foto profil telah dihapus.');
        $this->redirectRoute('profile');
    }

    public function saveProfile(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
        ]);

        Auth::user()->update($validated);

        session()->flash('success', 'Informasi profil berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.profile-page', [
            'user' => Auth::user()->fresh(),
        ]);
    }
}
