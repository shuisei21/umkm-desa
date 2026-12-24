<div class="max-w-4xl mx-auto px-4 sm:px-8 py-10 sm:py-14 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[var(--garis)] pb-5">
        <div>
            <h1 class="font-display text-3xl sm:text-4xl font-medium text-teks">Profil Saya</h1>
            <p class="text-sm text-redup mt-1">Kelola foto profil dan informasi kontak akun Anda.</p>
        </div>

        @if($user->hasRole('admin'))
            <a href="/admin/profile" class="he-btn he-btn-outline">Buka Profil di Panel Admin</a>
        @elseif($user->hasRole('penjual'))
            <a href="/penjual/profile" class="he-btn he-btn-outline">Buka Profil di Panel Penjual</a>
        @endif
    </div>

    {{-- Kartu Foto Profil --}}
    <section class="he-card p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
            {{-- Avatar / Pratinjau Bulat --}}
            <div class="relative shrink-0">
                @if($photo && ! $errors->has('photo'))
                    <img
                        src="{{ $photo->temporaryUrl() }}"
                        alt="Pratinjau foto profil"
                        class="w-28 h-28 rounded-full object-cover border-2 border-emas bg-krem"
                    >
                    <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-emas text-hijau px-2.5 py-0.5 text-[11px] font-bold">
                        Pratinjau
                    </span>
                @elseif($user->avatar_url)
                    <img
                        src="{{ $user->avatar_url }}"
                        alt="Foto profil {{ $user->name }}"
                        class="w-28 h-28 rounded-full object-cover border-2 border-[var(--garis-kuat)] bg-krem"
                    >
                @else
                    <div
                        class="w-28 h-28 rounded-full bg-hijau text-emas flex items-center justify-center font-display text-3xl font-semibold border-2 border-[var(--garis-emas)] select-none"
                        aria-label="Inisial {{ $user->initials }}"
                    >
                        {{ $user->initials }}
                    </div>
                @endif
            </div>

            <div class="flex-1 space-y-3 min-w-0">
                <div>
                    <h2 class="font-display text-xl font-medium text-teks">Foto Profil</h2>
                    <p class="text-sm text-redup mt-0.5">
                        Format JPG, PNG, atau WebP, maksimal 2 MB. Foto otomatis dipotong persegi 400×400 piksel.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <label class="he-btn he-btn-outline cursor-pointer">
                        <span>{{ $user->avatar_url ? 'Ganti foto' : 'Pilih foto' }}</span>
                        <input
                            type="file"
                            wire:model="photo"
                            accept="image/jpeg,image/png,image/webp"
                            class="sr-only"
                        >
                    </label>

                    @if($photo && ! $errors->has('photo'))
                        <button type="button" wire:click="savePhoto" wire:loading.attr="disabled" class="he-btn he-btn-primary">
                            <span wire:loading.remove wire:target="savePhoto">Simpan foto</span>
                            <span wire:loading wire:target="savePhoto">Menyimpan...</span>
                        </button>
                        <button type="button" wire:click="cancelPhoto" class="he-btn he-btn-outline">
                            Batal
                        </button>
                    @endif

                    @if($user->avatar_url && ! $photo)
                        <button
                            type="button"
                            wire:click="deletePhoto"
                            wire:confirm="Hapus foto profil Anda saat ini?"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-[10px] text-sm font-semibold text-terakota border border-[var(--terakota)]/30 hover:bg-[var(--terakota)]/10 cursor-pointer transition-colors"
                        >
                            Hapus foto
                        </button>
                    @endif
                </div>

                <div wire:loading wire:target="photo" class="text-xs font-medium text-redup">
                    Memuat pratinjau foto...
                </div>

                @error('photo')
                    <p class="text-sm font-medium text-terakota" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    {{-- Kartu Informasi Akun --}}
    <form wire:submit="saveProfile" class="he-card p-6 sm:p-8 space-y-5">
        <div>
            <h2 class="font-display text-xl font-medium text-teks">Informasi Akun</h2>
            <p class="text-sm text-redup mt-0.5">Digunakan untuk pengisian otomatis saat checkout pesanan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="profile-name" class="block text-sm font-medium text-teks mb-1.5">Nama lengkap</label>
                <input id="profile-name" type="text" wire:model="name" required class="he-input">
                @error('name') <p class="text-xs text-terakota mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="profile-email" class="block text-sm font-medium text-teks mb-1.5">Email</label>
                <input id="profile-email" type="email" value="{{ $user->email }}" disabled class="he-input opacity-70 cursor-not-allowed">
            </div>
            <div>
                <label for="profile-phone" class="block text-sm font-medium text-teks mb-1.5">No. WhatsApp / HP</label>
                <input id="profile-phone" type="text" wire:model="phone" placeholder="0812xxxxxxxx" class="he-input">
            </div>
            <div class="sm:col-span-2">
                <label for="profile-address" class="block text-sm font-medium text-teks mb-1.5">Alamat</label>
                <textarea id="profile-address" rows="3" wire:model="address" class="he-input" placeholder="Dusun, RT/RW, Desa..."></textarea>
            </div>
        </div>

        <div>
            <button type="submit" class="he-btn he-btn-primary">Simpan perubahan</button>
        </div>
    </form>
</div>
