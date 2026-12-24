<x-layouts.app title="Daftar Akun">
    <section class="max-w-5xl mx-auto px-4 sm:px-8 pt-10 sm:pt-14 pb-16 sm:pb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 rounded-[16px] overflow-hidden border border-[var(--garis)] bg-permukaan" style="box-shadow: var(--bayangan-kartu);">
            {{-- Panel Kiri: Identitas KOPDES (--hijau #132219 + bingkai lengkung garis emas) --}}
            <aside class="hidden lg:flex lg:col-span-5 relative bg-hijau text-teks-terang p-9 flex-col justify-between overflow-hidden">
                <div class="pointer-events-none absolute inset-0 opacity-65" aria-hidden="true"
                     style="background-image: radial-gradient(ellipse 90% 70% at 50% 85%, color-mix(in srgb, var(--hijau-lunak) 85%, transparent), transparent 72%), radial-gradient(ellipse 50% 40% at 80% 15%, color-mix(in srgb, var(--emas) 16%, transparent), transparent 70%);"></div>

                <div class="relative z-10">
                    <x-ui.kopdes-logo size="md" sub="Pasar UMKM Desa" :dark="true" />
                </div>

                <div class="relative z-10 my-7 mx-auto w-[210px]">
                    <div class="p-[10px] rounded-t-[9999px] rounded-b-none border border-[var(--garis-emas)]">
                        <div class="aspect-[4/4.3] w-full overflow-hidden rounded-t-[9999px] rounded-b-none bg-hijau-lunak">
                            <img
                                src="{{ asset('images/products/keranjang-bambu.webp') }}"
                                alt="Kerajinan anyaman bambu karya warga desa"
                                decoding="async"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    </div>
                </div>

                <div class="relative z-10 space-y-3">
                    <p class="font-display text-xl font-medium leading-snug text-teks-terang">
                        Satu akun untuk belanja atau berjualan di desa.
                    </p>
                    <ul class="space-y-1.5 text-sm text-[var(--teks-terang-redup)]">
                        <li>Pembeli: lacak pesanan dan beri ulasan produk.</li>
                        <li>Penjual UMKM: kelola katalog, stok, dan QRIS toko.</li>
                    </ul>
                </div>
            </aside>

            {{-- Panel Kanan: Form Daftar di atas --permukaan (#FBF7EF) --}}
            <div class="lg:col-span-7 p-6 sm:p-10 lg:p-12">
                <div class="flex lg:hidden items-center pb-5 mb-6 border-b border-[var(--garis)]">
                    <x-ui.kopdes-logo size="sm" sub="Pasar UMKM Desa" :dark="false" />
                </div>

                <div class="mb-6">
                    <h1 class="font-display text-3xl sm:text-[2.15rem] font-medium leading-tight text-teks">
                        Buat akun baru
                    </h1>
                    <p class="text-sm sm:text-[15px] text-redup mt-1.5">
                        Pilih peran sebagai pembeli atau penjual UMKM desa.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-[10px] he-badge-gagal px-4 py-3 text-sm font-medium space-y-1 w-full block" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @php $selectedRole = old('role', 'pembeli'); @endphp

                <form method="POST" action="{{ route('register.store') }}" class="space-y-4" id="kopdes-register-form">
                    @csrf

                    <div>
                        <span class="block text-sm font-medium text-teks mb-2">Daftar sebagai</span>
                        <div class="grid grid-cols-2 gap-3" role="radiogroup" aria-label="Pilih peran akun">
                            <label
                                data-role-card="pembeli"
                                class="cursor-pointer min-h-[48px] flex flex-col justify-center rounded-[10px] border px-4 py-2.5 text-left transition-colors {{ $selectedRole === 'pembeli' ? 'border-hijau bg-hijau text-teks-terang' : 'border-[var(--garis-kuat)] bg-krem text-teks' }}"
                            >
                                <input type="radio" name="role" value="pembeli" {{ $selectedRole === 'pembeli' ? 'checked' : '' }} class="sr-only">
                                <span class="text-sm font-semibold">Pembeli</span>
                                <span class="text-xs opacity-80">Belanja produk desa</span>
                            </label>

                            <label
                                data-role-card="penjual"
                                class="cursor-pointer min-h-[48px] flex flex-col justify-center rounded-[10px] border px-4 py-2.5 text-left transition-colors {{ $selectedRole === 'penjual' ? 'border-hijau bg-hijau text-teks-terang' : 'border-[var(--garis-kuat)] bg-krem text-teks' }}"
                            >
                                <input type="radio" name="role" value="penjual" {{ $selectedRole === 'penjual' ? 'checked' : '' }} class="sr-only">
                                <span class="text-sm font-semibold">Penjual UMKM</span>
                                <span class="text-xs opacity-80">Buka toko warga</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="reg-name" class="block text-sm font-medium text-teks mb-1.5">Nama lengkap</label>
                        <input id="reg-name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="he-input">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reg-email" class="block text-sm font-medium text-teks mb-1.5">Alamat email</label>
                            <input id="reg-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="he-input" placeholder="nama@contoh.com">
                        </div>
                        <div>
                            <label for="reg-phone" class="block text-sm font-medium text-teks mb-1.5">No. WhatsApp atau HP</label>
                            <input id="reg-phone" name="phone" type="text" value="{{ old('phone') }}" required autocomplete="tel" placeholder="0812xxxx" class="he-input">
                        </div>
                    </div>

                    <div>
                        <label for="reg-address" class="block text-sm font-medium text-teks mb-1.5">Alamat lengkap</label>
                        <textarea id="reg-address" name="address" rows="2" class="he-input">{{ old('address') }}</textarea>
                    </div>

                    <div id="kopdes-shop-fields" class="{{ $selectedRole === 'penjual' ? '' : 'hidden' }} space-y-4 p-4 sm:p-5 rounded-[12px] bg-krem border border-[var(--garis-kuat)]">
                        <p class="text-sm font-semibold text-hijau">Informasi toko UMKM</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="reg-shop-name" class="block text-sm font-medium text-teks mb-1.5">Nama toko UMKM</label>
                                <input id="reg-shop-name" name="shop_name" type="text" value="{{ old('shop_name') }}" class="he-input bg-permukaan" placeholder="Contoh: Dapur Keripik Bu Sari">
                            </div>
                            <div>
                                <label for="reg-village" class="block text-sm font-medium text-teks mb-1.5">Nama desa atau dusun</label>
                                <input id="reg-village" name="village_name" type="text" value="{{ old('village_name') }}" class="he-input bg-permukaan" placeholder="Contoh: Desa Sukamaju">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reg-password" class="block text-sm font-medium text-teks mb-1.5">Kata sandi</label>
                            <input id="reg-password" name="password" type="password" required autocomplete="new-password" class="he-input">
                        </div>
                        <div>
                            <label for="reg-password-confirm" class="block text-sm font-medium text-teks mb-1.5">Ulangi kata sandi</label>
                            <input id="reg-password-confirm" name="password_confirmation" type="password" required autocomplete="new-password" class="he-input">
                        </div>
                    </div>

                    <button type="submit" class="he-btn he-btn-primary w-full min-h-[48px] text-[15px] mt-2">
                        Daftar sekarang
                    </button>
                </form>

                <p class="mt-6 pt-5 border-t border-[var(--garis)] text-center text-sm text-redup">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-hijau he-underline-link ml-1">Masuk di sini</a>
                </p>
            </div>
        </div>
    </section>

    <script>
        (function () {
            var form = document.getElementById('kopdes-register-form');
            var shopFields = document.getElementById('kopdes-shop-fields');
            if (!form || !shopFields) return;

            var cards = form.querySelectorAll('[data-role-card]');
            var syncRole = function (role) {
                shopFields.classList.toggle('hidden', role !== 'penjual');
                cards.forEach(function (card) {
                    var active = card.getAttribute('data-role-card') === role;
                    card.classList.toggle('border-hijau', active);
                    card.classList.toggle('bg-hijau', active);
                    card.classList.toggle('text-teks-terang', active);
                    card.classList.toggle('border-[var(--garis-kuat)]', !active);
                    card.classList.toggle('bg-krem', !active);
                    card.classList.toggle('text-teks', !active);
                });
            };

            form.querySelectorAll('input[name="role"]').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    if (radio.checked) syncRole(radio.value);
                });
            });
        })();
    </script>
</x-layouts.app>
