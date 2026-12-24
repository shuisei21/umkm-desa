<x-filament-panels::page>
    <div class="kopdes-stack kopdes-narrow">
        {{-- Kartu Foto Profil --}}
        <section class="kopdes-card">
            <div class="kopdes-card-header">
                <h2 class="kopdes-card-title">Foto Profil</h2>
                <p class="kopdes-card-desc">
                    Format JPG, PNG, atau WebP, maksimal 2 MB. Foto otomatis dipotong persegi 400×400 piksel.
                </p>
            </div>

            <div class="kopdes-avatar-editor">
                <div class="kopdes-avatar-preview-wrap">
                    @if($photo && ! $errors->has('photo'))
                        <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto profil" class="kopdes-avatar-lg kopdes-avatar-ring-gold">
                        <span class="kopdes-avatar-tag">Pratinjau</span>
                    @elseif($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="Foto profil {{ $user->name }}" class="kopdes-avatar-lg">
                    @else
                        <div class="kopdes-avatar-lg kopdes-avatar-initials" aria-label="Inisial {{ $user->initials }}">
                            {{ $user->initials }}
                        </div>
                    @endif
                </div>

                <div class="kopdes-avatar-controls">
                    <div class="kopdes-actions-row" style="margin-top: 0;">
                        <label class="kopdes-btn kopdes-btn-emerald" style="cursor: pointer;">
                            <span>{{ $user->avatar_url ? 'Ganti Foto' : 'Pilih Foto' }}</span>
                            <input
                                type="file"
                                wire:model="photo"
                                accept="image/jpeg,image/png,image/webp"
                                style="display: none;"
                            >
                        </label>

                        @if($photo && ! $errors->has('photo'))
                            <button type="button" wire:click="savePhoto" wire:loading.attr="disabled" class="kopdes-btn kopdes-btn-primary">
                                <span wire:loading.remove wire:target="savePhoto">Simpan Foto</span>
                                <span wire:loading wire:target="savePhoto">Menyimpan...</span>
                            </button>
                            <button type="button" wire:click="cancelPhoto" class="kopdes-btn-danger-link">
                                Batal
                            </button>
                        @endif

                        @if($user->avatar_url && ! $photo)
                            <button
                                type="button"
                                wire:click="deletePhoto"
                                wire:confirm="Hapus foto profil Anda saat ini?"
                                class="kopdes-btn-danger-link"
                            >
                                Hapus Foto
                            </button>
                        @endif
                    </div>

                    <div wire:loading wire:target="photo" class="kopdes-list-meta">
                        Memuat pratinjau foto...
                    </div>

                    @error('photo')
                        <p class="kopdes-locked-meta" style="margin: 4px 0 0 0; font-size: 13px;" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- Kartu Informasi Akun --}}
        <form wire:submit.prevent="saveProfile" class="kopdes-card">
            <div class="kopdes-card-header">
                <h2 class="kopdes-card-title">Informasi Akun</h2>
                <p class="kopdes-card-desc">Perbarui nama tampilan dan nomor kontak Anda.</p>
            </div>

            <div class="kopdes-grid-2">
                <div class="kopdes-field">
                    <label class="kopdes-label">Nama Lengkap</label>
                    <input type="text" wire:model="name" required class="kopdes-input">
                    @error('name') <p class="kopdes-locked-meta" style="margin: 0; font-size: 12.5px;">{{ $message }}</p> @enderror
                </div>
                <div class="kopdes-field">
                    <label class="kopdes-label">Email</label>
                    <input type="email" value="{{ $user->email }}" disabled class="kopdes-input" style="opacity: 0.7; cursor: not-allowed;">
                </div>
                <div class="kopdes-field kopdes-col-span-2">
                    <label class="kopdes-label">No. WhatsApp / HP</label>
                    <input type="text" wire:model="phone" placeholder="0812xxxxxxxx" class="kopdes-input">
                </div>
            </div>

            <div class="kopdes-actions-row">
                <button type="submit" class="kopdes-btn kopdes-btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-filament-panels::page>
