<div>
    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-[#2E6F40] via-[#235732] to-[#3A2518] text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-4">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-xs font-bold tracking-wide">
                    Asli Karya Warga Desa &middot; Langsung dari Produsen
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                    Belanja Produk UMKM Desa Lebih Mudah &amp; Hangat
                </h1>
                <p class="text-[#F2E9DC]/90 text-sm sm:text-base max-w-xl leading-relaxed">
                    Temukan makanan olahan rumahan, kerajinan tangan, hingga hasil pertanian segar. Bisa ambil di tempat, antar kurir desa, atau kirim ekspedisi ke seluruh Indonesia.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('catalog') }}" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-[#3A2518] font-extrabold text-sm transition shadow-sm">
                        Jelajahi Katalog
                    </a>
                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-sm border border-white/25 transition">
                        Buka Toko UMKM
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 grid grid-cols-2 gap-3 text-sm">
                <div class="rounded-2xl bg-white/10 backdrop-blur p-4 border border-white/15">
                    <p class="font-extrabold text-lg">Ambil di Tempat</p>
                    <p class="text-xs text-[#F2E9DC]/85 mt-1">Tanpa ongkir dengan jadwal &amp; kode ambil aman.</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur p-4 border border-white/15">
                    <p class="font-extrabold text-lg">Lacak Produksi</p>
                    <p class="text-xs text-[#F2E9DC]/85 mt-1">Pantau progres produk buatan pesanan tahap demi tahap.</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur p-4 border border-white/15">
                    <p class="font-extrabold text-lg">QRIS &amp; Tunai</p>
                    <p class="text-xs text-[#F2E9DC]/85 mt-1">Bayar praktis lewat QRIS atau tunai saat serah terima.</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur p-4 border border-white/15">
                    <p class="font-extrabold text-lg">Pesan via WA</p>
                    <p class="text-xs text-[#F2E9DC]/85 mt-1">Tanya langsung ke pelaku UMKM dengan satu klik.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-12 mt-10">
        {{-- Etalase Musiman Aktif --}}
        @if($activeCollections->isNotEmpty())
            <section class="space-y-4">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-amber-700">Etalase Musiman Aktif</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#3A2518] mt-0.5">Spesial Periode Ini</h2>
                    </div>
                </div>

                @if($activeCollections->count() === 1)
                    @php $collection = $activeCollections->first(); @endphp
                    <div class="relative rounded-3xl overflow-hidden border border-[#D3B68D] bg-gradient-to-br from-[#4A3222] via-[#5A3B27] to-[#264D31] text-white shadow-sm">
                        @if($collection->banner_url)
                            <img src="{{ $collection->banner_url }}" alt="{{ $collection->name }}" loading="lazy"
                                 class="absolute inset-0 w-full h-full object-cover opacity-35">
                            <div class="absolute inset-0 bg-gradient-to-r from-[#2E1C12]/90 via-[#2E1C12]/70 to-[#1F3F28]/60"></div>
                        @else
                            <div class="pointer-events-none absolute -right-20 -top-20 w-72 h-72 rounded-full bg-amber-400/10 blur-2xl"></div>
                            <div class="pointer-events-none absolute -left-16 -bottom-24 w-72 h-72 rounded-full bg-emerald-400/10 blur-2xl"></div>
                        @endif

                        <div class="relative z-10 p-6 sm:p-8 lg:p-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                            <div class="lg:col-span-7 space-y-3.5">
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400 text-[#3A2518] text-xs font-extrabold shadow-xs">
                                    <span>Berakhir {{ $collection->ends_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>
                                <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug text-white">
                                    {{ $collection->name }}
                                </h3>
                                @if($collection->description)
                                    <p class="text-sm sm:text-base text-[#F2E9DC]/95 leading-relaxed max-w-xl">
                                        {{ $collection->description }}
                                    </p>
                                @endif
                                <div class="pt-1">
                                    <a href="{{ route('seasonal.show', $collection->slug) }}"
                                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-[#3A2518] font-extrabold text-sm transition shadow-sm">
                                        <span>Lihat Produk Etalase</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>

                            @if($collection->approvedProducts->isNotEmpty())
                                <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    @foreach($collection->approvedProducts->take(4) as $item)
                                        <a href="{{ route('products.show', $item->slug) }}"
                                           class="group rounded-2xl bg-white/10 hover:bg-white/18 backdrop-blur-xs border border-white/15 p-3.5 transition flex flex-col justify-between gap-1.5">
                                            <p class="font-bold text-sm text-white line-clamp-2 group-hover:text-amber-200 transition">
                                                {{ $item->name }}
                                            </p>
                                            <p class="text-xs font-extrabold text-amber-300">
                                                Rp {{ number_format($item->price, 0, ',', '.') }}
                                            </p>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach($activeCollections as $collection)
                            <a href="{{ route('seasonal.show', $collection->slug) }}"
                               class="group relative rounded-2xl overflow-hidden border border-[#D3B68D] bg-gradient-to-br from-[#4A3222] via-[#5A3B27] to-[#264D31] text-white min-h-[220px] flex flex-col justify-end p-6 shadow-sm">
                                @if($collection->banner_url)
                                    <img src="{{ $collection->banner_url }}" alt="{{ $collection->name }}" loading="lazy"
                                         class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:scale-105 transition duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#2E1C12]/90 via-[#2E1C12]/55 to-transparent"></div>
                                @else
                                    <div class="pointer-events-none absolute -right-12 -top-12 w-48 h-48 rounded-full bg-amber-400/10 blur-xl"></div>
                                @endif
                                <div class="relative z-10 space-y-2.5">
                                    <span class="inline-flex px-3 py-1 rounded-full bg-amber-400 text-[#3A2518] text-xs font-extrabold">
                                        Berakhir {{ $collection->ends_at->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                    <h3 class="text-xl sm:text-2xl font-extrabold leading-snug text-white">
                                        {{ $collection->name }}
                                    </h3>
                                    @if($collection->description)
                                        <p class="text-sm text-[#F2E9DC]/90 line-clamp-2 leading-relaxed">
                                            {{ $collection->description }}
                                        </p>
                                    @endif
                                    <span class="inline-flex items-center gap-1 text-xs font-extrabold text-amber-300 group-hover:text-amber-200 pt-1">
                                        Lihat Produk Etalase &rarr;
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- Kategori Produk --}}
        <section class="space-y-4">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#3A2518]">Kategori Produk Desa</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                @foreach($categories as $category)
                    <a href="{{ route('catalog', ['kategori' => $category->slug]) }}"
                       class="rounded-2xl bg-white border border-[#E5D3B8] p-4 hover:border-[#2E6F40] hover:bg-[#EFF7F1]/50 transition">
                        <p class="font-bold text-sm text-[#3A2518]">{{ $category->name }}</p>
                        <p class="text-xs text-[#6F4E37] mt-1">{{ $category->products_count }} produk</p>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Produk Unggulan --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#3A2518]">Produk Unggulan Desa</h2>
                <a href="{{ route('catalog') }}" class="text-sm font-bold text-[#2E6F40] hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="col-span-full rounded-2xl bg-white border border-[#E5D3B8] p-8 text-center text-sm text-[#6F4E37]">
                        Belum ada produk yang ditampilkan.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Toko UMKM Terbaru --}}
        <section class="space-y-4">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#3A2518]">Toko UMKM Desa Terverifikasi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($latestShops as $shop)
                    <a href="{{ route('shops.show', $shop->slug) }}"
                       class="rounded-2xl bg-white border border-[#E5D3B8] p-5 hover:border-[#2E6F40] transition flex flex-col justify-between gap-3">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-extrabold text-base text-[#3A2518]">{{ $shop->name }}</h3>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#EFF7F1] text-[#1B4326]">Terverifikasi</span>
                            </div>
                            <p class="text-xs font-semibold text-[#6F4E37] mt-1">{{ $shop->village_name }}</p>
                            <p class="text-sm text-[#533825] mt-2 line-clamp-2">{{ $shop->story }}</p>
                        </div>
                        <p class="text-xs font-bold text-[#2E6F40]">{{ $shop->products_count }} produk tersedia &rarr;</p>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</div>
