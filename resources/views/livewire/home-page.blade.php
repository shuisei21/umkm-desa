<div>
    {{-- =====================================================================
         HERO: Tenang, jelas, fokus cari produk & lihat produk asli
         ===================================================================== --}}
    <section class="relative bg-[#0E1F16] text-[#F5EEDF] pt-20 sm:pt-24 pb-10 sm:pb-14 overflow-hidden">
        {{-- Static tonal fallback (terlihat instan, tanpa WebGL / reduced-motion) --}}
        <div class="pointer-events-none absolute inset-0 z-0 opacity-45" aria-hidden="true"
             style="background-image: radial-gradient(ellipse 80% 60% at 50% 85%, rgba(47,93,58,0.45), transparent 70%), radial-gradient(ellipse 40% 35% at 78% 22%, rgba(217,164,65,0.12), transparent 70%);"></div>

        {{-- Lazy Three.js Background: garis kontur sawah terasering + partikel emas kabut pagi --}}
        <div data-hero-terrace-bg class="pointer-events-none absolute inset-0 z-0 opacity-0 transition-opacity duration-1000" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-8 pt-6 sm:pt-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            {{-- Kolom Kiri: Headline tegas 1 warna, 1 kalimat, 1 pencarian utama --}}
            <div class="lg:col-span-6 space-y-5 min-w-0">
                <h1 class="font-display text-[2.15rem] sm:text-5xl font-medium leading-[1.12] tracking-normal text-[#F5EEDF]">
                    <span class="block overflow-hidden"><span data-hero-line class="block">Belanja Produk</span></span>
                    <span class="block overflow-hidden"><span data-hero-line class="block">UMKM Desa</span></span>
                </h1>

                <p data-hero-copy class="text-[#F5EEDF]/82 text-base sm:text-[17px] leading-relaxed max-w-md">
                    Makanan olahan, kerajinan, hasil panen, dan minuman herbal langsung dari warga desa.
                </p>

                <form data-hero-cta action="{{ route('catalog') }}" method="GET" class="pt-1 max-w-md">
                    <div class="flex items-center rounded-[12px] bg-[#FBF7EE] p-1.5 shadow-[0_14px_30px_-14px_rgba(0,0,0,0.45)]">
                        <label for="hero-search" class="sr-only">Cari produk UMKM desa</label>
                        <svg class="w-4 h-4 text-[#1B1A17]/55 ml-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 5.15 5.15a7.5 7.5 0 0 0 11.5 11.5Z"/>
                        </svg>
                        <input
                            id="hero-search"
                            name="cari"
                            type="search"
                            placeholder="Cari keripik, madu, kopi, anyaman"
                            class="w-full min-h-[44px] bg-transparent px-3 text-sm sm:text-[15px] text-[#1B1A17] placeholder:text-[#1B1A17]/55 focus:outline-none"
                        >
                        <button type="submit" class="shrink-0 min-h-[44px] px-5 rounded-[9px] bg-[#D9A441] hover:bg-[#C38F2C] text-[#0E1F16] text-sm font-semibold transition-colors cursor-pointer">
                            Cari
                        </button>
                    </div>
                </form>

                <div data-hero-cta class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-1 text-sm">
                    <a href="{{ route('catalog') }}" class="he-underline-link text-[#F5EEDF] font-medium min-h-[44px]">
                        Jelajahi semua produk
                    </a>
                    <a href="{{ route('register') }}" class="he-underline-link text-[#D9A441] font-medium min-h-[44px]">
                        Buka toko UMKM
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: 2 produk asli menonjol, nama utuh & harga jelas --}}
            <div class="lg:col-span-6 grid grid-cols-2 gap-3 sm:gap-5 min-w-0">
                @foreach($featuredProducts->take(2) as $hp)
                    <a data-hero-float href="{{ route('products.show', $hp->slug) }}"
                       class="group flex flex-col rounded-[14px] bg-[#FBF7EE] text-[#1B1A17] overflow-hidden border border-[rgba(245,238,223,0.18)] shadow-[0_20px_44px_-18px_rgba(0,0,0,0.48)] transition-transform duration-300 hover:-translate-y-0.5 min-w-0">
                        <div class="relative aspect-[4/5] bg-[#EAE0CC] overflow-hidden">
                            <img
                                src="{{ $hp->primary_image_url }}"
                                alt="{{ $hp->name }}"
                                fetchpriority="high"
                                decoding="async"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                            >
                        </div>
                        <div class="p-3 sm:p-4 flex-1 flex flex-col gap-1 min-w-0">
                            <p class="text-xs text-[#1B1A17]/65">{{ $hp->shop?->village_name }}</p>
                            <p class="font-display text-sm sm:text-base font-medium leading-snug text-[#1B1A17] group-hover:text-[#2F5D3A] transition-colors">
                                {{ $hp->name }}
                            </p>
                            <p class="he-tabular text-sm sm:text-base font-semibold text-[#0E1F16] mt-auto pt-1 whitespace-nowrap">
                                Rp {{ number_format($hp->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         RINGKASAN LAYANAN: muncul SATU KALI saja (tanpa marquee duplikat)
         ===================================================================== --}}
    <section class="bg-[#FBF7EE] border-b border-[rgba(27,26,23,0.12)]" aria-label="Layanan pasar desa">
        <div data-service-strip class="max-w-7xl mx-auto px-4 sm:px-8 grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[rgba(27,26,23,0.1)]">
            <div data-service-item class="py-5 pr-3 sm:pr-5 flex items-start gap-3">
                <svg class="w-5 h-5 text-[#2F5D3A] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-[#1B1A17]">Ambil di tempat</p>
                    <p class="text-xs sm:text-[13px] text-[#1B1A17]/70 mt-0.5">Tanpa ongkir dengan kode ambil aman.</p>
                </div>
            </div>

            <div data-service-item class="py-5 pl-3 sm:px-5 flex items-start gap-3">
                <svg class="w-5 h-5 text-[#2F5D3A] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2.25M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-[#1B1A17]">Lacak produksi</p>
                    <p class="text-xs sm:text-[13px] text-[#1B1A17]/70 mt-0.5">Pantau progres produk buatan pesanan.</p>
                </div>
            </div>

            <div data-service-item class="py-5 pr-3 sm:px-5 flex items-start gap-3">
                <svg class="w-5 h-5 text-[#2F5D3A] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625h2.25v2.25H13.5v-2.25Zm3.375 3.375h2.25v2.25h-2.25v-2.25Zm0-3.375h2.25v2.25h-2.25v-2.25Zm-3.375 3.375h2.25v2.25H13.5v-2.25Z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-[#1B1A17]">QRIS dan tunai</p>
                    <p class="text-xs sm:text-[13px] text-[#1B1A17]/70 mt-0.5">Bayar praktis saat pesan atau serah terima.</p>
                </div>
            </div>

            <div data-service-item class="py-5 pl-3 sm:pl-5 flex items-start gap-3">
                <svg class="w-5 h-5 text-[#2F5D3A] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-[#1B1A17]">Pesan via WhatsApp</p>
                    <p class="text-xs sm:text-[13px] text-[#1B1A17]/70 mt-0.5">Tanya langsung ke pelaku UMKM.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         KONTEN UTAMA (Latar Krem Kertas #F5EEDF)
         ===================================================================== --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-14 sm:space-y-20 mt-12 sm:mt-16">
        {{-- ETALASE MUSIMAN AKTIF --}}
        @if($activeCollections->isNotEmpty())
            @php $featuredCollection = $activeCollections->first(); @endphp
            <section class="space-y-6">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 pb-5 border-b border-[rgba(27,26,23,0.12)]">
                    <div class="space-y-1.5 max-w-2xl min-w-0">
                        <h2 class="font-display text-2xl sm:text-4xl font-medium leading-tight text-[#1B1A17]">
                            {{ $featuredCollection->name }}
                        </h2>
                        <p class="text-sm sm:text-[15px] text-[#B5532F] font-medium">
                            Berakhir {{ $featuredCollection->ends_at->translatedFormat('d M Y') }}
                        </p>
                        @if($featuredCollection->description)
                            <p class="text-sm sm:text-[15px] text-[#1B1A17]/75 leading-relaxed pt-0.5">
                                {{ $featuredCollection->description }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-col sm:items-end gap-2 shrink-0">
                        <div data-countdown-end="{{ $featuredCollection->ends_at->toIso8601String() }}" class="inline-flex items-center gap-3 sm:gap-4" aria-label="Hitung mundur etalase">
                            <div class="text-center min-w-[46px]">
                                <span class="block overflow-hidden"><p data-cd-days class="he-tabular font-display text-2xl sm:text-3xl font-medium text-[#0E1F16] leading-none">00</p></span>
                                <p class="text-xs text-[#1B1A17]/65 mt-1">hari</p>
                            </div>
                            <span class="font-display text-xl text-[#1B1A17]/35 -mt-4">:</span>
                            <div class="text-center min-w-[46px]">
                                <span class="block overflow-hidden"><p data-cd-hours class="he-tabular font-display text-2xl sm:text-3xl font-medium text-[#0E1F16] leading-none">00</p></span>
                                <p class="text-xs text-[#1B1A17]/65 mt-1">jam</p>
                            </div>
                            <span class="font-display text-xl text-[#1B1A17]/35 -mt-4">:</span>
                            <div class="text-center min-w-[46px]">
                                <span class="block overflow-hidden"><p data-cd-minutes class="he-tabular font-display text-2xl sm:text-3xl font-medium text-[#0E1F16] leading-none">00</p></span>
                                <p class="text-xs text-[#1B1A17]/65 mt-1">menit</p>
                            </div>
                            <span class="font-display text-xl text-[#1B1A17]/35 -mt-4">:</span>
                            <div class="text-center min-w-[46px]">
                                <span class="block overflow-hidden"><p data-cd-seconds class="he-tabular font-display text-2xl sm:text-3xl font-medium text-[#0E1F16] leading-none">00</p></span>
                                <p class="text-xs text-[#1B1A17]/65 mt-1">detik</p>
                            </div>
                        </div>

                        <a href="{{ route('seasonal.show', $featuredCollection->slug) }}"
                           class="he-underline-link text-sm font-semibold text-[#0E1F16] min-h-[44px]">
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
                           class="group rounded-[14px] overflow-hidden bg-[#FBF7EE] border border-[rgba(27,26,23,0.12)] flex flex-col min-w-0 hover:border-[#2F5D3A]/45 transition-colors">
                            <div class="aspect-[4/3] bg-[#EAE0CC] overflow-hidden">
                                @if($catImg)
                                    <img
                                        src="{{ $catImg }}"
                                        alt="{{ $category->name }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                    >
                                @endif
                            </div>
                            <div class="p-3 sm:p-3.5">
                                <p class="font-display text-sm sm:text-base font-medium text-[#1B1A17] leading-snug group-hover:text-[#2F5D3A] transition-colors">
                                    {{ $category->name }}
                                </p>
                                <p class="text-xs text-[#1B1A17]/65 mt-0.5 he-tabular">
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
                    <div class="col-span-full he-card p-10 text-center text-sm text-[#1B1A17]/70">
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
                                <h3 class="font-display text-lg sm:text-xl font-medium text-[#1B1A17] group-hover:text-[#2F5D3A] transition-colors">
                                    {{ $shop->name }}
                                </h3>
                                <x-ui.badge tone="leaf" class="shrink-0">Terverifikasi</x-ui.badge>
                            </div>
                            <p class="text-xs sm:text-sm font-medium text-[#B5532F]">{{ $shop->village_name }}</p>
                            <p class="text-sm text-[#1B1A17]/75 leading-relaxed line-clamp-3">{{ $shop->story }}</p>
                        </div>

                        <p class="text-sm font-semibold text-[#0E1F16] pt-3 border-t border-[rgba(27,26,23,0.1)]">
                            {{ $shop->products_count }} produk tersedia
                        </p>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</div>
