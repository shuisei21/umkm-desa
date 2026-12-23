<div>
    {{-- =====================================================================
         HERO: Asimetris 7/5 di atas Hutan Tua (#0E1F16) + Grain + Tenun Tipis
         ===================================================================== --}}
    <section class="relative bg-[#0E1F16] text-[#F5EEDF] he-grain he-tenun-dark overflow-hidden pt-24 sm:pt-28">
        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 pt-8 sm:pt-12 pb-12 sm:pb-16 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Kolom Kiri (7/12): Eyebrow, Headline Serif 2 baris + aksen italik kunyit, Paragraf, 2 CTA --}}
            <div class="lg:col-span-7 space-y-6">
                <p data-hero-eyebrow class="he-eyebrow text-[#D9A441]">
                    Asli karya warga desa &middot; Langsung dari produsen
                </p>

                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.4rem] font-normal leading-[1.09] tracking-normal text-[#F5EEDF]">
                    <span class="block overflow-hidden"><span data-hero-line class="block">Belanja Produk UMKM Desa</span></span>
                    <span class="block overflow-hidden"><span data-hero-line class="block">Lebih Mudah &amp; <em class="italic text-[#D9A441] font-normal">Hangat</em></span></span>
                </h1>

                <p data-hero-copy class="text-[#F5EEDF]/78 text-base sm:text-lg leading-relaxed max-w-xl">
                    Temukan makanan olahan rumahan, kerajinan tangan, hingga hasil pertanian segar. Bisa ambil di tempat, antar kurir desa, atau kirim ekspedisi ke seluruh Indonesia.
                </p>

                <div data-hero-cta class="flex flex-wrap items-center gap-3.5 pt-2">
                    <x-ui.button variant="primary" href="{{ route('catalog') }}" data-magnetic>
                        Jelajahi Katalog
                    </x-ui.button>
                    <x-ui.button variant="outline-light" href="{{ route('register') }}">
                        Buka Toko UMKM
                    </x-ui.button>
                </div>
            </div>

            {{-- Kolom Kanan (5/12): Foto bermask lengkung gapura + 1 kartu kecil melayang --}}
            <div class="lg:col-span-5 relative flex justify-center lg:justify-end">
                <div data-hero-parallax class="relative w-full max-w-[380px] sm:max-w-[420px]">
                    <div data-hero-arch class="he-arch relative aspect-[4/5] w-full overflow-hidden bg-[#162B20] border border-[rgba(245,238,223,0.22)] shadow-[0_32px_70px_-24px_rgba(0,0,0,0.65)] ring-1 ring-[#D9A441]/15">
                        <img
                            data-hero-photo
                            src="{{ $heroImage }}"
                            alt="Pemandangan pagi persawahan berundak dan rumah joglo desa Indonesia"
                            fetchpriority="high"
                            decoding="async"
                            class="w-full h-full object-cover scale-[1.03] will-change-transform"
                        >
                        {{-- Soft editorial warm vignette so photo melts seamlessly into Hutan Tua hero --}}
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0E1F16]/55 via-transparent to-[#0E1F16]/12"></div>
                        <div class="pointer-events-none absolute inset-0 ring-1 ring-inset ring-[rgba(245,238,223,0.14)] he-arch"></div>
                    </div>

                    {{-- Satu kartu kecil melayang (bukan 4 kartu glass identik) --}}
                    <div data-hero-float data-hero-float-parallax class="absolute -bottom-5 -left-4 sm:-left-8 max-w-[235px] rounded-[14px] bg-[#FBF7EE] text-[#1B1A17] px-4 py-3.5 border border-[rgba(27,26,23,0.12)] shadow-[0_18px_40px_-16px_rgba(0,0,0,0.45)]">
                        <p class="he-eyebrow text-[10px] text-[#B5532F] mb-1">Ambil di Tempat</p>
                        <p class="font-display text-base font-medium leading-snug text-[#0E1F16]">
                            Diambil di balai desa
                        </p>
                        <p class="text-[11px] text-[#1B1A17]/65 mt-0.5">
                            Tanpa ongkir &middot; kode pengambilan aman
                        </p>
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
