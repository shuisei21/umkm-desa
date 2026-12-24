<x-layouts.app title="Masuk">
    <section class="max-w-5xl mx-auto px-4 sm:px-8 pt-10 sm:pt-14 pb-16 sm:pb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 rounded-[16px] overflow-hidden border border-[var(--garis)] bg-permukaan" style="box-shadow: var(--bayangan-kartu);">
            {{-- Panel Kiri: Identitas KOPDES (--hijau #132219 + bingkai lengkung garis emas) --}}
            <aside class="hidden lg:flex lg:col-span-5 relative bg-hijau text-teks-terang p-9 flex-col justify-between overflow-hidden">
                <div class="pointer-events-none absolute inset-0 opacity-65" aria-hidden="true"
                     style="background-image: radial-gradient(ellipse 90% 70% at 50% 85%, color-mix(in srgb, var(--hijau-lunak) 85%, transparent), transparent 72%), radial-gradient(ellipse 50% 40% at 80% 15%, color-mix(in srgb, var(--emas) 16%, transparent), transparent 70%);"></div>

                <div class="relative z-10">
                    <x-ui.kopdes-logo size="md" sub="Pasar UMKM Desa" :dark="true" />
                </div>

                {{-- Foto produk desa dalam bingkai lengkung senada dengan hero & logo --}}
                <div class="relative z-10 my-7 mx-auto w-[210px]">
                    <div class="p-[10px] rounded-t-[9999px] rounded-b-none border border-[var(--garis-emas)]">
                        <div class="aspect-[4/4.3] w-full overflow-hidden rounded-t-[9999px] rounded-b-none bg-hijau-lunak">
                            <img
                                src="{{ asset('images/products/madu-hutan.webp') }}"
                                alt="Madu hutan randu murni produk UMKM desa"
                                decoding="async"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    </div>
                </div>

                <div class="relative z-10 space-y-2.5">
                    <p class="font-display text-xl font-medium leading-snug text-teks-terang">
                        Belanja langsung dari warga desa.
                    </p>
                    <p class="text-sm text-[var(--teks-terang-redup)] leading-relaxed">
                        Pantau pesanan, simpan keranjang per toko, dan pilih ambil di tempat atau antar kurir desa.
                    </p>
                </div>
            </aside>

            {{-- Panel Kanan: Form Masuk di atas --permukaan (#FBF7EF) --}}
            <div class="lg:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-center">
                <div class="flex lg:hidden items-center pb-5 mb-6 border-b border-[var(--garis)]">
                    <x-ui.kopdes-logo size="sm" sub="Pasar UMKM Desa" :dark="false" />
                </div>

                <div class="mb-7">
                    <h1 class="font-display text-3xl sm:text-[2.15rem] font-medium leading-tight text-teks">
                        Masuk ke akun
                    </h1>
                    <p class="text-sm sm:text-[15px] text-redup mt-1.5">
                        Belanja produk UMKM desa atau kelola toko Anda.
                    </p>
                </div>

                @if (session('info'))
                    <div class="mb-6 rounded-[10px] he-badge-menunggu px-4 py-3 text-sm font-medium w-full" role="status">
                        {{ session('info') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-[10px] he-badge-gagal px-4 py-3 text-sm font-medium w-full" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-teks mb-1.5">Alamat email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            class="he-input"
                            placeholder="nama@contoh.com"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-teks mb-1.5">Kata sandi</label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                class="he-input pr-12"
                                placeholder="Masukkan kata sandi"
                            >
                            <button
                                type="button"
                                data-toggle-pw="password"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 w-11 inline-flex items-center justify-center text-redup hover:text-teks cursor-pointer rounded-r-[10px]"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <label class="inline-flex items-center gap-2.5 text-sm text-redup min-h-[36px] cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-[var(--garis-kuat)] accent-[var(--hijau)]">
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit" class="he-btn he-btn-primary w-full min-h-[48px] text-[15px]">
                        Masuk sekarang
                    </button>
                </form>

                <div class="mt-7 pt-6 border-t border-[var(--garis)] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                    <p class="text-redup">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-hijau he-underline-link ml-1">Daftar di sini</a>
                    </p>
                    <a href="/penjual" class="text-xs sm:text-sm font-medium text-terakota he-underline-link self-start sm:self-auto">
                        Masuk panel penjual
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.getAttribute('data-toggle-pw'));
                if (input) input.type = input.type === 'password' ? 'text' : 'password';
            });
        });
    </script>
</x-layouts.app>
