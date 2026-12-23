<div class="max-w-6xl mx-auto px-4 sm:px-6 pt-28 pb-16 space-y-10">
    {{-- Banner + Countdown --}}
    <section
        class="relative rounded-[14px] overflow-hidden bg-[#0E1F16] he-grain he-tenun-dark text-[#F5EEDF] p-7 sm:p-12 border border-[rgba(245,238,223,.12)]"
        data-countdown-end="{{ $collection->ends_at->toIso8601String() }}"
    >
        @if($collection->banner_url)
            <img src="{{ $collection->banner_url }}" alt="{{ $collection->name }}"
                 class="absolute inset-0 w-full h-full object-cover opacity-30">
            <div class="absolute inset-0 bg-[#0E1F16]/70"></div>
        @endif

        <div class="relative z-10 max-w-2xl space-y-5">
            <p class="he-eyebrow text-[#D9A441]">Etalase Musiman Desa</p>
            <h1 class="font-display text-3xl sm:text-5xl font-medium leading-[1.08] text-[#F5EEDF]">{{ $collection->name }}</h1>
            <p class="text-sm sm:text-base text-[#F5EEDF]/80 leading-relaxed">{{ $collection->description }}</p>

            <div class="pt-3">
                <p class="he-eyebrow text-[#D9A441] mb-3">Berakhir Dalam</p>
                <div data-cd-wrap class="inline-grid grid-cols-4 gap-3 sm:gap-5 text-left">
                    <div class="border-r border-[rgba(245,238,223,.16)] pr-3 sm:pr-5">
                        <p class="font-display he-tabular text-2xl sm:text-4xl font-medium text-[#F5EEDF]" data-cd-days>00</p>
                        <p class="text-[11px] uppercase tracking-[0.12em] text-[#F5EEDF]/65 mt-1">Hari</p>
                    </div>
                    <div class="border-r border-[rgba(245,238,223,.16)] pr-3 sm:pr-5">
                        <p class="font-display he-tabular text-2xl sm:text-4xl font-medium text-[#F5EEDF]" data-cd-hours>00</p>
                        <p class="text-[11px] uppercase tracking-[0.12em] text-[#F5EEDF]/65 mt-1">Jam</p>
                    </div>
                    <div class="border-r border-[rgba(245,238,223,.16)] pr-3 sm:pr-5">
                        <p class="font-display he-tabular text-2xl sm:text-4xl font-medium text-[#F5EEDF]" data-cd-minutes>00</p>
                        <p class="text-[11px] uppercase tracking-[0.12em] text-[#F5EEDF]/65 mt-1">Menit</p>
                    </div>
                    <div>
                        <p class="font-display he-tabular text-2xl sm:text-4xl font-medium text-[#D9A441]" data-cd-seconds>00</p>
                        <p class="text-[11px] uppercase tracking-[0.12em] text-[#F5EEDF]/65 mt-1">Detik</p>
                    </div>
                </div>
                <p data-cd-ended class="hidden text-sm font-medium text-[#D9A441]">Periode etalase ini telah berakhir.</p>
            </div>
        </div>
    </section>

    <section class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 border-b border-[rgba(27,26,23,.12)] pb-4">
            <h2 class="font-display text-2xl sm:text-3xl font-medium text-[#1B1A17]">Produk dalam Etalase <span class="he-tabular text-[#1B1A17]/55">({{ $products->count() }})</span></h2>
            <a href="{{ route('catalog') }}" class="he-underline-link text-sm font-medium text-[#2F5D3A]">Lihat Katalog Lainnya &rarr;</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @forelse($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-10 text-center text-sm text-[#1B1A17]/70">
                    Belum ada produk yang disetujui pada etalase ini.
                </div>
            @endforelse
        </div>
    </section>
</div>
