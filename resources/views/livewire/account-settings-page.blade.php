<div class="max-w-4xl mx-auto px-4 sm:px-8 py-10 sm:py-14 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[var(--garis)] pb-5">
        <div>
            <h1 class="font-display text-3xl sm:text-4xl font-medium text-teks">Akun &amp; Alamat Saya</h1>
            <p class="text-sm text-redup mt-1">Perbarui alamat pengiriman dan jaga keamanan kata sandi akun Anda.</p>
        </div>

        <a href="{{ route('orders.index') }}" class="he-btn he-btn-outline self-start sm:self-auto">
            Lihat Pesanan Saya
        </a>
    </div>

    {{-- 1. Profil & Alamat Pengiriman --}}
    <form wire:submit="saveProfile" class="he-card p-6 sm:p-8 space-y-5">
        <div>
            <h2 class="font-display text-xl sm:text-2xl font-medium text-teks">Profil &amp; Alamat Pengiriman</h2>
            <p class="text-sm text-redup mt-1">Alamat dan nomor HP ini otomatis diisikan saat Anda checkout pesanan.</p>
        </div>

        @if(session('profile_success'))
            <div class="he-alert-sukses rounded-[10px] px-4 py-3 text-sm font-medium" role="status">
                {{ session('profile_success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="account-name" class="block text-sm font-medium text-teks mb-1.5">Nama lengkap</label>
                <input id="account-name" type="text" wire:model="name" required autocomplete="name" class="he-input">
                @error('name') <p class="text-xs font-medium text-terakota mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="account-email" class="block text-sm font-medium text-teks mb-1.5">Alamat email</label>
                <input id="account-email" type="email" value="{{ $user?->email }}" disabled class="he-input opacity-70 cursor-not-allowed">
            </div>

            <div class="sm:col-span-2">
                <label for="account-phone" class="block text-sm font-medium text-teks mb-1.5">Nomor WhatsApp / HP</label>
                <input id="account-phone" type="text" wire:model="phone" required autocomplete="tel" placeholder="0812xxxxxxxx" class="he-input">
                @error('phone') <p class="text-xs font-medium text-terakota mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="account-address" class="block text-sm font-medium text-teks mb-1.5">Alamat lengkap pengiriman</label>
                <textarea id="account-address" rows="3" wire:model="address" autocomplete="street-address" placeholder="Contoh: Dusun Krajan RT 02 / RW 01, Desa Sukamaju, patokan dekat balai desa" class="he-input"></textarea>
                @error('address') <p class="text-xs font-medium text-terakota mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-1">
            <button type="submit" wire:loading.attr="disabled" wire:target="saveProfile" class="he-btn he-btn-primary">
                <span wire:loading.remove wire:target="saveProfile">Simpan profil &amp; alamat</span>
                <span wire:loading wire:target="saveProfile">Menyimpan...</span>
            </button>
        </div>
    </form>

    {{-- 2. Ganti Kata Sandi --}}
    <form wire:submit="updatePassword" class="he-card p-6 sm:p-8 space-y-5">
        <div>
            <h2 class="font-display text-xl sm:text-2xl font-medium text-teks">Ganti Kata Sandi</h2>
            <p class="text-sm text-redup mt-1">Gunakan minimal 8 karakter dan jangan bagikan kata sandi Anda kepada siapa pun.</p>
        </div>

        @if(session('password_success'))
            <div class="he-alert-sukses rounded-[10px] px-4 py-3 text-sm font-medium" role="status">
                {{ session('password_success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label for="current-password" class="block text-sm font-medium text-teks mb-1.5">Kata sandi saat ini</label>
                <div class="relative">
                    <input id="current-password" type="password" wire:model="current_password" required autocomplete="current-password" class="he-input pr-12" placeholder="Masukkan kata sandi lama">
                    <button type="button" data-toggle-pw="current-password" aria-label="Tampilkan atau sembunyikan kata sandi saat ini"
                            class="absolute inset-y-0 right-0 w-11 inline-flex items-center justify-center text-redup hover:text-teks cursor-pointer rounded-r-[10px]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                    </button>
                </div>
                @error('current_password') <p class="text-xs font-medium text-terakota mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="new-password" class="block text-sm font-medium text-teks mb-1.5">Kata sandi baru</label>
                <div class="relative">
                    <input id="new-password" type="password" wire:model="password" required autocomplete="new-password" class="he-input pr-12" placeholder="Minimal 8 karakter">
                    <button type="button" data-toggle-pw="new-password" aria-label="Tampilkan atau sembunyikan kata sandi baru"
                            class="absolute inset-y-0 right-0 w-11 inline-flex items-center justify-center text-redup hover:text-teks cursor-pointer rounded-r-[10px]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                    </button>
                </div>
                @error('password') <p class="text-xs font-medium text-terakota mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="new-password-confirmation" class="block text-sm font-medium text-teks mb-1.5">Ulangi kata sandi baru</label>
                <div class="relative">
                    <input id="new-password-confirmation" type="password" wire:model="password_confirmation" required autocomplete="new-password" class="he-input pr-12" placeholder="Ketik ulang kata sandi baru">
                    <button type="button" data-toggle-pw="new-password-confirmation" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                            class="absolute inset-y-0 right-0 w-11 inline-flex items-center justify-center text-redup hover:text-teks cursor-pointer rounded-r-[10px]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="pt-1">
            <button type="submit" wire:loading.attr="disabled" wire:target="updatePassword" class="he-btn he-btn-forest">
                <span wire:loading.remove wire:target="updatePassword">Ubah kata sandi</span>
                <span wire:loading wire:target="updatePassword">Memperbarui...</span>
            </button>
        </div>
    </form>

    <script>
        document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
            if (btn.dataset.pwBound) return;
            btn.dataset.pwBound = '1';
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.getAttribute('data-toggle-pw'));
                if (input) input.type = input.type === 'password' ? 'text' : 'password';
            });
        });
    </script>
</div>
