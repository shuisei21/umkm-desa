<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    {{-- Banner + Countdown --}}
    <section
        class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-[#4A3222] via-[#5A3B27] to-[#264D31] text-white p-6 sm:p-10 border border-[#D3B68D]"
        x-data="{
            endTime: new Date('{{ $collection->ends_at->toIso8601String() }}').getTime(),
            days: 0, hours: 0, minutes: 0, seconds: 0, ended: false,
            tick() {
                const diff = this.endTime - Date.now();
                if (diff <= 0) { this.ended = true; return; }
                this.days = Math.floor(diff / (1000 * 60 * 60 * 24));
                this.hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                this.minutes = Math.floor((diff / (1000 * 60)) % 60);
                this.seconds = Math.floor((diff / 1000) % 60);
            }
        }"
        x-init="tick(); setInterval(() => tick(), 1000)"
    >
        @if($collection->banner_url)
            <img src="{{ $collection->banner_url }}" alt="{{ $collection->name }}"
                 class="absolute inset-0 w-full h-full object-cover opacity-35">
            <div class="absolute inset-0 bg-gradient-to-r from-[#2E1C12]/90 via-[#2E1C12]/70 to-[#1F3F28]/60"></div>
        @else
            <div class="pointer-events-none absolute -right-20 -top-20 w-72 h-72 rounded-full bg-amber-400/10 blur-2xl"></div>
            <div class="pointer-events-none absolute -left-16 -bottom-24 w-72 h-72 rounded-full bg-emerald-400/10 blur-2xl"></div>
        @endif

        <div class="relative z-10 max-w-2xl space-y-4">
            <span class="inline-flex px-3 py-1 rounded-full bg-amber-400 text-[#3A2518] text-xs font-extrabold uppercase tracking-wider">
                Etalase Musiman Desa
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold">{{ $collection->name }}</h1>
            <p class="text-sm sm:text-base text-[#F2E9DC]">{{ $collection->description }}</p>

            <div class="pt-2">
                <p class="text-xs font-bold uppercase tracking-wider text-amber-200 mb-2">Berakhir Dalam:</p>
                <div x-show="!ended" class="inline-grid grid-cols-4 gap-2 sm:gap-3 text-center">
                    <div class="rounded-xl bg-black/40 backdrop-blur px-3 py-2 min-w-[64px]">
                        <p class="text-xl sm:text-2xl font-extrabold" x-text="days">0</p>
                        <p class="text-[10px] uppercase text-amber-200">Hari</p>
                    </div>
                    <div class="rounded-xl bg-black/40 backdrop-blur px-3 py-2 min-w-[64px]">
                        <p class="text-xl sm:text-2xl font-extrabold" x-text="hours">0</p>
                        <p class="text-[10px] uppercase text-amber-200">Jam</p>
                    </div>
                    <div class="rounded-xl bg-black/40 backdrop-blur px-3 py-2 min-w-[64px]">
                        <p class="text-xl sm:text-2xl font-extrabold" x-text="minutes">0</p>
                        <p class="text-[10px] uppercase text-amber-200">Menit</p>
                    </div>
                    <div class="rounded-xl bg-black/40 backdrop-blur px-3 py-2 min-w-[64px]">
                        <p class="text-xl sm:text-2xl font-extrabold" x-text="seconds">0</p>
                        <p class="text-[10px] uppercase text-amber-200">Detik</p>
                    </div>
                </div>
                <p x-show="ended" class="text-sm font-bold text-amber-300">Periode etalase ini telah berakhir.</p>
            </div>
        </div>
    </section>

    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-[#3A2518]">Produk dalam Etalase ({{ $products->count() }})</h2>
            <a href="{{ route('catalog') }}" class="text-sm font-bold text-[#2E6F40] hover:underline">Lihat Katalog Lainnya &rarr;</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-[#E5D3B8] p-8 text-center text-sm text-[#6F4E37]">
                    Belum ada produk yang disetujui pada etalase ini.
                </div>
            @endforelse
        </div>
    </section>
</div>
