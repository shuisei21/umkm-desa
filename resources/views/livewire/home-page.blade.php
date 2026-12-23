<div>
    {{-- =====================================================================
         HERO: Jelas & Mewah — Search Pasar + Kategori Cepat + Showcase Produk Asli
         ===================================================================== --}}
    <section class="relative bg-[#0E1F16] text-[#F5EEDF] he-grain he-tenun-dark overflow-hidden pt-20 sm:pt-24">
        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 pt-6 sm:pt-8 pb-8 sm:pb-12 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            {{-- Kolom Kiri (6/12): Eyebrow, Headline 2 baris tegas, Search Bar, Quick Categories, CTA --}}
            <div class="lg:col-span-6 space-y-5">
                <p data-hero-eyebrow class="he-eyebrow text-[#D9A441]">
                    Marketplace Resmi KOPDES &middot; Langsung dari Warga Desa
                </p>

                <h1 class="font-display text-[2.25rem] sm:text-[2.85rem] lg:text-[3.1rem] xl:text-[3.35rem] font-normal leading-[1.1] tracking-normal text-[#F5EEDF]">
                    <span class="block overflow-hidden"><span data-hero-line class="block">Belanja Produk Desa</span></span>
                    <span class="block overflow-hidden"><span data-hero-line class="block">Lebih Mudah &amp; <em class="italic text-[#D9A441] font-normal">Hangat</em></span></span>
                </h1>

                <p data-hero-copy class="text-[#F5EEDF]/78 text-sm sm:text-base leading-relaxed max-w-lg">
                    Makanan olahan, kerajinan tangan, hingga hasil panen segar langsung dari pelaku UMKM desa. Ambil di tempat, kurir desa, atau ekspedisi.
                </p>

                {{-- Search Bar Langsung ke Katalog (Instant Marketplace Affordance) --}}
                <form data-hero-cta action="{{ route('catalog') }}" method="GET" class="pt-1 max-w-lg">
                    <div class="flex items-center rounded-[12px] bg-[#FBF7EE] p-1.5 shadow-[0_14px_34px_-12px_rgba(0,0,0,0.45)] ring-1 ring-[#D9A441]/25">
                        <label for="hero-search" class="sr-only">Cari produk UMKM desa</label>
                        <svg class="w-4 h-4 text-[#1B1A17]/50 ml-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 5.15 5.15a7.5 7.5 0 0 0 11.5 11.5Z"/>
                        </svg>
                        <input
                            id="hero-search"
                            name="cari"
                            type="search"
                            placeholder="Cari keripik, madu, kopi, anyaman..."
                            class="w-full min-h-[42px] bg-transparent px-3 text-sm text-[#1B1A17] placeholder:text-[#1B1A17]/50 focus:outline-none"
                        >
                        <button type="submit" class="shrink-0 min-h-[42px] px-5 rounded-[9px] bg-[#D9A441] hover:bg-[#C38F2C] text-[#0E1F16] text-sm font-semibold transition cursor-pointer">
                            Cari
                        </button>
                    </div>
                </form>

                {{-- Quick Category Chips --}}
                @if($categories->isNotEmpty())
                    <div data-hero-cta class="flex flex-wrap items-center gap-2 pt-0.5 max-w-lg">
                        @foreach($categories->take(5) as $cat)
                            <a href="{{ route('catalog', ['kategori' => $cat->slug]) }}"
                               class="inline-flex items-center min-h-[32px] px-3 py-1 rounded-full text-xs font-medium bg-[rgba(245,238,223,0.08)] hover:bg-[rgba(217,164,65,0.22)] text-[#F5EEDF]/90 hover:text-[#F5EEDF] border border-[rgba(245,238,223,0.16)] transition">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <div data-hero-cta class="flex flex-wrap items-center gap-4 pt-1">
                    <x-ui.button variant="primary" href="{{ route('catalog') }}" data-magnetic>
                        Jelajahi Katalog
                    </x-ui.button>
                    <a href="{{ route('register') }}" class="he-underline-link text-sm font-medium text-[#F5EEDF]/90 hover:text-[#D9A441] min-h-[44px]">
                        Buka Toko UMKM &rarr;
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan (6/12): Foto Desa Editorial + 2 Kartu Produk Asli Berharga (langsung terbaca sebagai marketplace) --}}
            <div class="lg:col-span-6 relative">
                <div data-hero-parallax class="grid grid-cols-12 gap-3.5 sm:gap-4 items-end">
                    {{-- Kartu Utama: Foto Pemandangan Desa Editorial dalam Arch --}}
                    <div data-hero-arch class="col-span-7 he-arch relative aspect-[4/5] w-full overflow-hidden bg-[#162B20] border border-[rgba(245,238,223,0.2)] shadow-[0_28px_60px_-24px_rgba(0,0,0,0.65)]">
                        <img
                            data-hero-photo
                            src="{{ $heroImage }}"
                            alt="Pemandangan pagi persawahan berundak dan rumah joglo desa Indonesia"
                            fetchpriority="high"
                            decoding="async"
                            class="w-full h-full object-cover scale-[1.03] will-change-transform"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0E1F16]/85 via-[#0E1F16]/15 to-transparent"></div>
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 p-4 sm:p-5 text-[#F5EEDF]">
                            <p class="he-eyebrow text-[10px] text-[#D9A441]">Terverifikasi</p>
                            <p class="font-display text-lg sm:text-xl font-medium leading-snug mt-0.5">
                                {{ $latestShops->count() }} Toko UMKM Desa
                            </p>
                            <p class="text-[11px] text-[#F5EEDF]/75 mt-0.5">
                                Ambil di balai desa &middot; kode aman
                            </p>
                        </div>
                    </div>

                    {{-- Kolom Produk Asli (2 kartu nyata berharga & tautan produk) --}}
                    <div class="col-span-5 space-y-3.5 sm:space-y-4">
                        @foreach($featuredProducts->take(2) as $hp)
                            <a data-hero-float href="{{ route('products.show', $hp->slug) }}"
                               class="group block rounded-[14px] bg-[#FBF7EE] text-[#1B1A17] overflow-hidden border border-[rgba(245,238,223,0.2)] shadow-[0_18px_40px_-16px_rgba(0,0,0,0.5)] hover:-translate-y-0.5 transition-transform duration-300">
                                <div class="relative aspect-[4/3] bg-[#EAE0CC] overflow-hidden">
                                    <img
                                        src="{{ $hp->primary_image_url }}"
                                        alt="{{ $hp->name }}"
                                        decoding="async"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.05]"
                                    >
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#FBF7EE]/92 text-[#0E1F16] backdrop-blur-xs">
                                        {{ $hp->is_made_to_order ? 'Pesan Dulu' : 'Siap Kirim' }}
                                    </span>
                                </div>
                                <div class="p-3">
                                    <p class="text-[10px] text-[#1B1A17]/60 truncate">{{ $hp->shop?->village_name }}</p>
                                    <p class="font-display text-sm font-medium leading-tight text-[#1B1A17] line-clamp-1 mt-0.5 group-hover:text-[#2F5D3A] transition">
                                        {{ $hp->name }}
                                    </p>
                                    <p class="he-tabular text-xs sm:text-sm font-semibold text-[#0E1F16] mt-1 whitespace-nowrap">
                                        Rp {{ number_format($hp->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Strip 4 Layanan Horizontal di dasar hero (dipisah garis tipis, bukan kartu glass) --}}
        <div class="relative z-10 border-t border-[rgba(245,238,223,0.16)] bg-[#0B1912]/60">
            <div data-service-strip class="max-w-7xl mx-auto px-5 sm:px-8 grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[rgba(245,238,223,0.14)]">
                <div data-service-item class="py-5 pr-4 lg:pr-6 flex items-start gap-3">
                    <svg class="w-5 h-5 text-[#D9A441] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-[#F5EEDF]">Ambil di Tempat</p>
                        <p class="text-xs text-[#F5EEDF]/68 mt-0.5">Tanpa ongkir, jadwal &amp; kode ambil aman.</p>
                    </div>
                </div>

                <div data-service-item class="py-5 pl-4 lg:px-6 flex items-start gap-3">
                    <svg class="w-5 h-5 text-[#D9A441] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2.25M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-[#F5EEDF]">Lacak Produksi</p>
                        <p class="text-xs text-[#F5EEDF]/68 mt-0.5">Pantau progres tahap demi tahap.</p>
                    </div>
                </div>

                <div data-service-item class="py-5 pr-4 lg:px-6 flex items-start gap-3">
                    <svg class="w-5 h-5 text-[#D9A441] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625h2.25v2.25H13.5v-2.25Zm3.375 3.375h2.25v2.25h-2.25v-2.25Zm0-3.375h2.25v2.25h-2.25v-2.25Zm-3.375 3.375h2.25v2.25H13.5v-2.25Z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-[#F5EEDF]">QRIS &amp; Tunai</p>
                        <p class="text-xs text-[#F5EEDF]/68 mt-0.5">Bayar praktis saat serah terima.</p>
                    </div>
                </div>

                <div data-service-item class="py-5 pl-4 lg:pl-6 flex items-start gap-3">
                    <svg class="w-5 h-5 text-[#D9A441] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-[#F5EEDF]">Pesan via WA</p>
                        <p class="text-xs text-[#F5EEDF]/68 mt-0.5">Tanya langsung ke pelaku UMKM.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         MARQUEE PITA KUNYIT antara Hero & Etalase
         ===================================================================== --}}
    <div class="he-marquee overflow-hidden bg-[#D9A441] border-y border-[#0E1F16]/12 py-3.5 select-none" aria-hidden="true">
        <div class="he-marquee-track text-xs font-semibold uppercase tracking-[0.18em] text-[#0E1F16]">
            @for($m = 0; $m < 2; $m++)
                <div class="flex items-center gap-8 pr-8 shrink-0">
                    <span>Asli Karya Warga Desa</span>
                    <span class="text-[#0E1F16]/50">&bull;</span>
                    <span>Langsung dari Produsen</span>
                    <span class="text-[#0E1F16]/50">&bull;</span>
                    <span>Ambil di Tempat</span>
                    <span class="text-[#0E1F16]/50">&bull;</span>
                    <span>Lacak Produksi</span>
                    <span class="text-[#0E1F16]/50">&bull;</span>
                    <span>Bayar QRIS &amp; Tunai</span>
                    <span class="text-[#0E1F16]/50">&bull;</span>
                    <span>Pesan via WhatsApp</span>
                    <span class="text-[#0E1F16]/50">&bull;</span>
                </div>
            @endfor
        </div>
    </div>

    {{-- =====================================================================
         KONTEN UTAMA (Latar Krem Kertas #F5EEDF — kontras dengan hero gelap)
         ===================================================================== --}}
    <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-20 sm:space-y-24 mt-16 sm:mt-20">
        {{-- ETALASE MUSIMAN AKTIF (Countdown 4 digit elegan + 4 kartu produk 4:5) --}}
        @if($activeCollections->isNotEmpty())
            @php $featuredCollection = $activeCollections->first(); @endphp
            <section class="space-y-8">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-6 border-b border-[rgba(27,26,23,0.12)]">
                    <div class="space-y-2 max-w-2xl">
                        <p class="he-eyebrow text-[#B5532F]">
                            Etalase Musiman Aktif &middot; Berakhir {{ $featuredCollection->ends_at->translatedFormat('d M Y') }}
                        </p>
                        <h2 class="font-display text-3xl sm:text-5xl font-normal leading-[1.08] text-[#1B1A17]">
                            {{ $featuredCollection->name }}
                        </h2>
                        @if($featuredCollection->description)
                            <p class="text-sm sm:text-base text-[#1B1A17]/72 leading-relaxed pt-1">
                                {{ $featuredCollection->description }}
                            </p>
                        @endif
                    </div>

                    {{-- 4 Digit Countdown Elegan (progressive vanilla JS) --}}
                    <div class="flex flex-col sm:items-end gap-3 shrink-0">
                        <div data-countdown-end="{{ $featuredCollection->ends_at->toIso8601String() }}" class="inline-flex items-center gap-3 sm:gap-4" aria-label="Hitung mundur etalase">
                            <div class="text-center min-w-[52px]">
                                <span class="block overflow-hidden"><p data-cd-days class="he-tabular font-display text-3xl sm:text-4xl font-medium text-[#0E1F16] leading-none">00</p></span>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#1B1A17]/55 mt-1.5">Hari</p>
                            </div>
                            <span class="font-display text-2xl text-[#B5532F]/60 -mt-4">:</span>
                            <div class="text-center min-w-[52px]">
                                <span class="block overflow-hidden"><p data-cd-hours class="he-tabular font-display text-3xl sm:text-4xl font-medium text-[#0E1F16] leading-none">00</p></span>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#1B1A17]/55 mt-1.5">Jam</p>
                            </div>
                            <span class="font-display text-2xl text-[#B5532F]/60 -mt-4">:</span>
                            <div class="text-center min-w-[52px]">
                                <span class="block overflow-hidden"><p data-cd-minutes class="he-tabular font-display text-3xl sm:text-4xl font-medium text-[#0E1F16] leading-none">00</p></span>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#1B1A17]/55 mt-1.5">Menit</p>
                            </div>
                            <span class="font-display text-2xl text-[#B5532F]/60 -mt-4">:</span>
                            <div class="text-center min-w-[52px]">
                                <span class="block overflow-hidden"><p data-cd-seconds class="he-tabular font-display text-3xl sm:text-4xl font-medium text-[#0E1F16] leading-none">00</p></span>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#1B1A17]/55 mt-1.5">Detik</p>
                            </div>
                        </div>

                        <a href="{{ route('seasonal.show', $featuredCollection->slug) }}"
                           class="he-underline-link text-sm font-semibold text-[#0E1F16]">
                            Lihat Produk Etalase &rarr;
                        </a>
                    </div>
                </div>

                @if($featuredCollection->approvedProducts->isNotEmpty())
                    <div data-product-grid class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                        @foreach($featuredCollection->approvedProducts->take(4) as $product)
                            <x-product-card :product="$product" :quickAdd="true" />
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- KATEGORI PRODUK DESA: Bento Editorial Asimetris (mobile: horizontal scroll-snap) --}}
        @if($categories->isNotEmpty())
            <section class="space-y-8">
                <x-ui.section-heading
                    eyebrow="Koleksi Kriya & Pangan"
                    title="Kategori Produk Desa"
                    :linkHref="route('catalog')"
                    linkLabel="Jelajahi Semua"
                />

                <div class="flex md:grid md:grid-cols-12 md:auto-rows-[240px] gap-4 sm:gap-5 overflow-x-auto md:overflow-visible snap-x snap-mandatory he-no-scrollbar -mx-5 px-5 md:mx-0 md:px-0">
                    @foreach($categories->take(5) as $idx => $category)
                        @php
                            $num = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            $spanClass = match ($idx) {
                                0 => 'md:col-span-5 md:row-span-2 aspect-[4/5] md:aspect-auto',
                                1 => 'md:col-span-4 aspect-[4/3] md:aspect-auto',
                                2 => 'md:col-span-3 aspect-[4/3] md:aspect-auto',
                                3 => 'md:col-span-3 aspect-[4/3] md:aspect-auto',
                                default => 'md:col-span-4 aspect-[4/3] md:aspect-auto',
                            };
                            $catImg = $category->products->first()?->primary_image_url;
                        @endphp
                        <a href="{{ route('catalog', ['kategori' => $category->slug]) }}"
                           data-cat-tile
                           class="group relative shrink-0 w-[76vw] sm:w-[46vw] md:w-auto snap-start rounded-[14px] overflow-hidden border border-[rgba(27,26,23,0.12)] bg-[#EAE0CC] {{ $spanClass }} flex flex-col justify-end">
                            @if($catImg)
                                <div data-cat-media class="absolute -inset-2 will-change-transform">
                                    <img
                                        src="{{ $catImg }}"
                                        alt="{{ $category->name }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.04]"
                                    >
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0E1F16]/85 via-[#0E1F16]/25 to-transparent pointer-events-none"></div>
                            @else
                                <div class="absolute inset-0 bg-[#162B20]"></div>
                            @endif

                            <div class="relative z-10 p-5 sm:p-6 flex items-end justify-between gap-3 text-[#F5EEDF]">
                                <div>
                                    <p class="he-tabular font-display italic text-sm text-[#D9A441]">{{ $num }}</p>
                                    <h3 class="font-display text-xl sm:text-2xl font-medium leading-tight mt-0.5">
                                        {{ $category->name }}
                                    </h3>
                                </div>
                                <span class="text-xs font-medium text-[#F5EEDF]/80 shrink-0">
                                    {{ $category->products_count }} produk
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- PRODUK UNGGULAN DESA --}}
        <section class="space-y-8">
            <x-ui.section-heading
                eyebrow="Pilihan Kurasi"
                title="Produk Unggulan Desa"
                :linkHref="route('catalog')"
                linkLabel="Lihat Semua"
            />

            <div data-product-grid class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                @forelse($featuredProducts as $product)
                    <x-product-card :product="$product" :quickAdd="true" />
                @empty
                    <div class="col-span-full he-card p-10 text-center text-sm text-[#1B1A17]/65">
                        Belum ada produk yang ditampilkan.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- TOKO UMKM DESA TERVERIFIKASI --}}
        <section class="space-y-8">
            <x-ui.section-heading
                eyebrow="Mitra Pengrajin & Dapur Desa"
                title="Toko UMKM Desa Terverifikasi"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($latestShops as $shop)
                    <a href="{{ route('shops.show', $shop->slug) }}"
                       class="he-card group p-6 flex flex-col justify-between gap-5">
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="font-display text-xl font-medium text-[#1B1A17] group-hover:text-[#2F5D3A] transition">
                                    {{ $shop->name }}
                                </h3>
                                <x-ui.badge tone="leaf" class="shrink-0">Terverifikasi</x-ui.badge>
                            </div>
                            <p class="he-eyebrow text-[11px] text-[#B5532F]">{{ $shop->village_name }}</p>
                            <p class="text-sm text-[#1B1A17]/72 leading-relaxed line-clamp-3">{{ $shop->story }}</p>
                        </div>

                        <p class="text-xs font-semibold text-[#0E1F16] pt-3 border-t border-[rgba(27,26,23,0.1)] flex items-center justify-between">
                            <span>{{ $shop->products_count }} produk tersedia</span>
                            <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </p>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</div>
