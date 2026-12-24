<div>
    {{-- =====================================================================
         HERO: Hijau tua (--hijau #132219), kontur sawah Three.js, spotlight lengkung
         ===================================================================== --}}
    <section class="relative bg-hijau text-teks-terang pt-20 sm:pt-24 pb-10 sm:pb-14 overflow-hidden">
        {{-- Static tonal fallback (tanpa WebGL / reduced-motion) --}}
        <div class="pointer-events-none absolute inset-0 z-0 opacity-50" aria-hidden="true"
             style="background-image: radial-gradient(ellipse 80% 60% at 50% 85%, color-mix(in srgb, var(--hijau-lunak) 90%, transparent), transparent 70%), radial-gradient(ellipse 40% 35% at 78% 22%, color-mix(in srgb, var(--emas) 14%, transparent), transparent 70%);"></div>

        {{-- Lazy Three.js Background --}}
        <div data-hero-terrace-bg class="pointer-events-none absolute inset-0 z-0 opacity-0 transition-opacity duration-1000" aria-hidden="true"></div>

        {{-- Gradient mask ketat hanya di belakang headline, paragraf, dan pencarian --}}
        <div class="pointer-events-none absolute inset-0 z-[1] hidden lg:block" aria-hidden="true"
             style="background-image: radial-gradient(ellipse 38% 58% at 22% 46%, color-mix(in srgb, var(--hijau) 86%, transparent) 0%, color-mix(in srgb, var(--hijau) 44%, transparent) 52%, transparent 80%);"></div>
        <div class="pointer-events-none absolute inset-0 z-[1] lg:hidden" aria-hidden="true"
             style="background-image: radial-gradient(ellipse 92% 40% at 50% 24%, color-mix(in srgb, var(--hijau) 82%, transparent) 0%, color-mix(in srgb, var(--hijau) 40%, transparent) 58%, transparent 85%);"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-8 pt-6 sm:pt-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            {{-- Kolom Kiri: Headline 1 warna, 1 kalimat, pencarian utama --}}
            <div class="lg:col-span-6 space-y-5 min-w-0">
                <h1 class="font-display text-[2.15rem] sm:text-5xl font-medium leading-[1.12] tracking-normal text-teks-terang">
                    <span class="block overflow-hidden"><span data-hero-line class="block">Belanja Produk</span></span>
                    <span class="block overflow-hidden"><span data-hero-line class="block">UMKM Desa</span></span>
                </h1>

                <p data-hero-copy class="text-[var(--teks-terang-redup)] text-base sm:text-[17px] leading-relaxed max-w-md">
                    Makanan olahan, kerajinan, hasil panen, dan minuman herbal langsung dari warga desa.
                </p>

                <form data-hero-cta action="{{ route('catalog') }}" method="GET" class="pt-1 max-w-md">
                    <div class="flex items-center rounded-[12px] bg-permukaan p-1.5 shadow-[0_14px_30px_-14px_rgba(0,0,0,0.45)]">
                        <label for="hero-search" class="sr-only">Cari produk UMKM desa</label>
                        <svg class="w-4 h-4 text-redup ml-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 5.15 5.15a7.5 7.5 0 0 0 11.5 11.5Z"/>
                        </svg>
                        <input
                            id="hero-search"
                            name="cari"
                            type="search"
                            placeholder="Cari keripik, madu, kopi, anyaman"
                            class="w-full min-h-[44px] bg-transparent px-3 text-sm sm:text-[15px] text-teks placeholder:text-redup focus:outline-none"
                        >
                        <button type="submit" class="shrink-0 min-h-[44px] px-5 rounded-[9px] bg-emas hover:bg-emas-hover text-hijau text-sm font-semibold transition-colors cursor-pointer">
                            Cari
                        </button>
                    </div>
                </form>

                <div data-hero-cta class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-1 text-sm">
                    <a href="{{ route('catalog') }}" class="he-underline-link text-teks-terang font-medium min-h-[44px]">
                        Jelajahi semua produk
                    </a>
                    <a href="{{ route('register') }}" class="he-underline-link text-emas font-medium min-h-[44px]">
                        Buka toko UMKM
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: Satu produk unggulan dalam bingkai lengkung + garis emas 12px --}}
            @php
                $spotlightProducts = collect();
                if ($activeCollections->isNotEmpty() && $activeCollections->first()->approvedProducts->isNotEmpty()) {
                    $spotlightProducts = $activeCollections->first()->approvedProducts->take(4)->values();
                }
                if ($spotlightProducts->isEmpty()) {
                    $spotlightProducts = $featuredProducts->take(4)->values();
                }
            @endphp

            @if($spotlightProducts->isNotEmpty())
                <div class="lg:col-span-6 flex justify-center lg:justify-end min-w-0">
                    <div
                        data-hero-float
                        data-hero-spotlight
                        class="w-[80%] max-w-[300px] lg:w-[290px] xl:w-[310px] min-w-0"
                        role="region"
                        aria-roledescription="carousel"
                        aria-label="Produk unggulan desa"
                    >
                        <div class="grid">
                            @foreach($spotlightProducts as $idx => $sp)
                                <a
                                    href="{{ route('products.show', $sp->slug) }}"
                                    data-spotlight-slide="{{ $idx }}"
                                    aria-hidden="{{ $idx === 0 ? 'false' : 'true' }}"
                                    tabindex="{{ $idx === 0 ? '0' : '-1' }}"
                                    class="col-start-1 row-start-1 group block focus-visible:outline-2 focus-visible:outline-[var(--emas)] focus-visible:outline-offset-4 transition-opacity duration-700 motion-reduce:transition-none {{ $idx === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}"
                                >
                                    <div class="p-[12px] rounded-t-[9999px] rounded-b-none border border-[var(--garis-emas)] transition-colors duration-300 group-hover:border-emas">
                                        <div class="aspect-[4/4.2] w-full overflow-hidden rounded-t-[9999px] rounded-b-none bg-hijau-lunak">
                                            <img
                                                src="{{ $sp->primary_image_url }}"
                                                alt="{{ $sp->name }}"
                                                @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif
                                                decoding="async"
                                                class="w-full h-full object-cover transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none group-hover:scale-[1.03]"
                                            >
                                        </div>
                                    </div>

                                    <div class="pt-4 space-y-1 text-left">
                                        <p class="font-display text-lg sm:text-xl font-medium leading-snug text-teks-terang">
                                            {{ $sp->name }}
                                        </p>
                                        <p class="text-sm text-[var(--teks-terang-redup)]">
                                            {{ $sp->shop?->village_name ?? $sp->shop?->name }}
                                        </p>
                                        <div class="pt-1.5 flex items-baseline justify-between gap-3">
                                            <p class="he-tabular text-base sm:text-lg font-semibold text-emas whitespace-nowrap">
                                                Rp {{ number_format($sp->price, 0, ',', '.') }}
                                            </p>
                                            <span class="he-underline-link text-sm font-medium text-teks-terang whitespace-nowrap">
                                                Lihat produk
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        @if($spotlightProducts->count() > 1)
                            <div class="mt-3 flex items-center gap-1" role="tablist" aria-label="Pilih produk unggulan">
                                @foreach($spotlightProducts as $idx => $sp)
                                    <button
                                        type="button"
                                        data-spotlight-dot="{{ $idx }}"
                                        aria-label="Tampilkan {{ $sp->name }}"
                                        aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}"
                                        class="min-w-[32px] min-h-[36px] inline-flex items-center justify-center cursor-pointer rounded-full"
                                    >
                                        <span data-dot-pill class="block w-2 h-2 rounded-full transition-opacity duration-300 {{ $idx === 0 ? 'bg-emas opacity-100' : 'bg-teks-terang opacity-35' }}"></span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- =====================================================================
         RINGKASAN LAYANAN: muncul SATU KALI di atas --permukaan (#FBF7EF)
         ===================================================================== --}}
    <section class="bg-permukaan border-b border-[var(--garis)]" aria-label="Layanan pasar desa">
        <div data-service-strip class="max-w-7xl mx-auto px-4 sm:px-8 grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[var(--garis)]">
            <div data-service-item class="py-5 pr-3 sm:pr-5 flex items-start gap-3">
                <svg class="w-5 h-5 text-hijau shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-teks">Ambil di tempat</p>
                    <p class="text-xs sm:text-[13px] text-redup mt-0.5">Tanpa ongkir dengan kode ambil aman.</p>
                </div>
            </div>

            <div data-service-item class="py-5 pl-3 sm:px-5 flex items-start gap-3">
                <svg class="w-5 h-5 text-hijau shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2.25M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-teks">Lacak produksi</p>
                    <p class="text-xs sm:text-[13px] text-redup mt-0.5">Pantau progres produk buatan pesanan.</p>
                </div>
            </div>

            <div data-service-item class="py-5 pr-3 sm:px-5 flex items-start gap-3">
                <svg class="w-5 h-5 text-hijau shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625h2.25v2.25H13.5v-2.25Zm3.375 3.375h2.25v2.25h-2.25v-2.25Zm0-3.375h2.25v2.25h-2.25v-2.25Zm-3.375 3.375h2.25v2.25H13.5v-2.25Z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-teks">QRIS dan tunai</p>
                    <p class="text-xs sm:text-[13px] text-redup mt-0.5">Bayar praktis saat pesan atau serah terima.</p>
                </div>
            </div>

            <div data-service-item class="py-5 pl-3 sm:pl-5 flex items-start gap-3">
                <svg class="w-5 h-5 text-hijau shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-teks">Pesan via WhatsApp</p>
                    <p class="text-xs sm:text-[13px] text-redup mt-0.5">Tanya langsung ke pelaku UMKM.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         KONTEN UTAMA (di atas --krem #F5EEDF)
         ===================================================================== --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-14 sm:space-y-20 mt-12 sm:mt-16">
        {{-- ETALASE MUSIMAN AKTIF --}}
        @if($activeCollections->isNotEmpty())
            @php $featuredCollection = $activeCollections->first(); @endphp
            <section class="space-y-6">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 pb-5 border-b border-[var(--garis)]">
                    <div class="space-y-1.5 max-w-2xl min-w-0">
                        <h2 class="font-display text-2xl sm:text-4xl font-medium leading-tight text-teks">
                            {{ $featuredCollection->name }}
                        </h2>
                        <p class="text-sm sm:text-[15px] text-terakota font-semibold">
                            Berakhir {{ $featuredCollection->ends_at->translatedFormat('d M Y') }}
                        </p>
                        @if($featuredCollection->description)
                            <p class="text-sm sm:text-[15px] text-redup leading-relaxed pt-0.5">
                                {{ $featuredCollection->description }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-col sm:items-end gap-2 shrink-0">
                        <div data-countdown-end="{{ $featuredCollection->ends_at->toIso8601String() }}" class="inline-flex items-center gap-3 sm:gap-4" aria-label="Hitung mundur etalase">
                            <div class="text-center min-w-[46px]">
                                <span class="block overflow-hidden"><p data-cd-days class="he-tabular font-display text-2xl sm:text-3xl font-medium text-hijau leading-none">00</p></span>
                                <p class="text-xs text-redup mt-1">hari</p>
                            </div>
                            <span class="font-display text-xl text-redup/55 -mt-4">:</span>
                            <div class="text-center min-w-[46px]">
                                <span class="block overflow-hidden"><p data-cd-hours class="he-tabular font-display text-2xl sm:text-3xl font-medium text-hijau leading-none">00</p></span>
                                <p class="text-xs text-redup mt-1">jam</p>
                            </div>
                            <span class="font-display text-xl text-redup/55 -mt-4">:</span>
                            <div class="text-center min-w-[46px]">
                                <span class="block overflow-hidden"><p data-cd-minutes class="he-tabular font-display text-2xl sm:text-3xl font-medium text-hijau leading-none">00</p></span>
                                <p class="text-xs text-redup mt-1">menit</p>
                            </div>
                            <span class="font-display text-xl text-redup/55 -mt-4">:</span>
                            <div class="text-center min-w-[46px]">
                                <span class="block overflow-hidden"><p data-cd-seconds class="he-tabular font-display text-2xl sm:text-3xl font-medium text-terakota leading-none">00</p></span>
                                <p class="text-xs text-redup mt-1">detik</p>
                            </div>
                        </div>

                        <a href="{{ route('seasonal.show', $featuredCollection->slug) }}"
                           class="he-underline-link text-sm font-semibold text-hijau min-h-[44px]">
                            Lihat semua produk promo
                        </a>
                    </div>
                </div>

                @if($featuredCollection->approvedProducts->isNotEmpty())
                    <div data-product-grid class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                        @foreach($featuredCollection->approvedProducts->take(4) as $product)
                            <x-product-card :product="$product" :quickAdd="true" />
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- KATEGORI PRODUK DESA --}}
        @if($categories->isNotEmpty())
            <section class="space-y-6">
                <x-ui.section-heading
                    title="Kategori produk"
                    subtitle="Pilih sesuai kebutuhan rumah tangga atau oleh-oleh"
                    :linkHref="route('catalog')"
                    linkLabel="Lihat semua"
                />

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
                    @foreach($categories->take(5) as $category)
                        @php $catImg = $category->products->first()?->primary_image_url; @endphp
                        <a href="{{ route('catalog', ['kategori' => $category->slug]) }}"
                           class="he-card group overflow-hidden flex flex-col min-w-0">
                            <div class="aspect-[4/3] bg-krem overflow-hidden">
                                @if($catImg)
                                    <img
                                        src="{{ $catImg }}"
                                        alt="{{ $category->name }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover transition-transform duration-500 motion-reduce:transition-none group-hover:scale-[1.03]"
                                    >
                                @endif
                            </div>
                            <div class="p-3 sm:p-3.5">
                                <p class="font-display text-sm sm:text-base font-medium text-teks leading-snug group-hover:text-terakota transition-colors">
                                    {{ $category->name }}
                                </p>
                                <p class="text-xs text-redup mt-0.5 he-tabular">
                                    {{ $category->products_count }} produk
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- PRODUK UNGGULAN DESA --}}
        <section class="space-y-6">
            <x-ui.section-heading
                title="Produk unggulan desa"
                subtitle="Siap dipesan langsung dari warga"
                :linkHref="route('catalog')"
                linkLabel="Lihat semua"
            />

            <div data-product-grid class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                @forelse($featuredProducts as $product)
                    <x-product-card :product="$product" :quickAdd="true" />
                @empty
                    <div class="col-span-full he-card p-10 text-center text-sm text-redup">
                        Belum ada produk yang ditampilkan.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- TOKO UMKM DESA TERVERIFIKASI --}}
        <section class="space-y-6">
            <x-ui.section-heading
                title="Toko UMKM terverifikasi"
                subtitle="Dikelola langsung oleh warga desa"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                @foreach($latestShops as $shop)
                    <a href="{{ route('shops.show', $shop->slug) }}"
                       class="he-card group p-5 sm:p-6 flex flex-col justify-between gap-4 min-w-0">
                        <div class="space-y-2">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="font-display text-lg sm:text-xl font-medium text-teks group-hover:text-terakota transition-colors">
                                    {{ $shop->name }}
                                </h3>
                                <x-ui.badge tone="sukses" class="shrink-0">Terverifikasi</x-ui.badge>
                            </div>
                            <p class="text-xs sm:text-sm font-medium text-terakota">{{ $shop->village_name }}</p>
                            <p class="text-sm text-redup leading-relaxed line-clamp-3">{{ $shop->story }}</p>
                        </div>

                        <p class="text-sm font-semibold text-hijau pt-3 border-t border-[var(--garis)]">
                            {{ $shop->products_count }} produk tersedia
                        </p>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</div>
