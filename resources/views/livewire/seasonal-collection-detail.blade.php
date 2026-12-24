<div class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 sm:pt-12 pb-16 space-y-10">
    {{-- Banner Etalase Musiman (Hero-style header dalam --hijau) --}}
    <section
        class="relative rounded-[14px] overflow-hidden bg-hijau text-teks-terang p-7 sm:p-12 border border-[var(--garis-terang)]"
        data-countdown-end="{{ $collection->ends_at->toIso8601String() }}"
    >
        @if($collection->banner_url)
            <img src="{{ $collection->banner_url }}" alt="{{ $collection->name }}"
                 class="absolute inset-0 w-full h-full object-cover opacity-30">
            <div class="absolute inset-0 bg-hijau/70"></div>
        @endif

        <div class="relative z-10 max-w-2xl space-y-5">
            <x-ui.badge tone="terakota">Etalase musiman desa</x-ui.badge>
            <h1 class="font-display text-3xl sm:text-5xl font-medium leading-[1.08] text-teks-terang">{{ $collection->name }}</h1>
            <p class="text-sm sm:text-base text-[var(--teks-terang-redup)] leading-relaxed">{{ $collection->description }}</p>

            <div class="pt-2">
                <p class="text-xs font-medium text-emas mb-3">Berakhir dalam</p>
                <div data-cd-wrap class="inline-grid grid-cols-4 gap-3 sm:gap-5 text-left">
                    <div class="border-r border-[var(--garis-terang)] pr-3 sm:pr-5">
                        <p class="font-display he-tabular text-2xl sm:text-4xl font-medium text-teks-terang" data-cd-days>00</p>
                        <p class="text-xs text-[var(--teks-terang-redup)] mt-1">hari</p>
                    </div>
                    <div class="border-r border-[var(--garis-terang)] pr-3 sm:pr-5">
                        <p class="font-display he-tabular text-2xl sm:text-4xl font-medium text-teks-terang" data-cd-hours>00</p>
                        <p class="text-xs text-[var(--teks-terang-redup)] mt-1">jam</p>
                    </div>
                    <div class="border-r border-[var(--garis-terang)] pr-3 sm:pr-5">
                        <p class="font-display he-tabular text-2xl sm:text-4xl font-medium text-teks-terang" data-cd-minutes>00</p>
                        <p class="text-xs text-[var(--teks-terang-redup)] mt-1">menit</p>
                    </div>
                    <div>
                        <p class="font-display he-tabular text-2xl sm:text-4xl font-medium text-emas" data-cd-seconds>00</p>
                        <p class="text-xs text-[var(--teks-terang-redup)] mt-1">detik</p>
                    </div>
                </div>
                <p data-cd-ended class="hidden text-sm font-medium text-emas">Periode etalase ini telah berakhir.</p>
            </div>
        </div>
    </section>

    <section class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 border-b border-[var(--garis)] pb-4">
            <h2 class="font-display text-2xl sm:text-3xl font-medium text-teks">Produk dalam etalase <span class="he-tabular text-redup">({{ $products->count() }})</span></h2>
            <a href="{{ route('catalog') }}" class="he-underline-link text-sm font-semibold text-hijau">Lihat katalog lainnya</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-5">
            @forelse($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full bg-permukaan rounded-[14px] border border-[var(--garis)] p-10 text-center text-sm text-redup">
                    Belum ada produk yang disetujui pada etalase ini.
                </div>
            @endforelse
        </div>
    </section>
</div>
