<div class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 sm:pt-12 pb-16 space-y-12">
    <nav class="text-xs sm:text-sm font-medium text-redup flex items-center gap-2" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-hijau transition-colors">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog') }}" class="hover:text-hijau transition-colors">Katalog</a>
        <span>/</span>
        <span class="text-teks truncate">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
        {{-- Galeri Foto --}}
        <div class="lg:col-span-6 space-y-3">
            <div class="aspect-[4/5] rounded-[14px] overflow-hidden bg-permukaan border border-[var(--garis)]">
                <img src="{{ $selectedImage }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>

            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-2.5">
                    @foreach($product->images as $img)
                        <button type="button" wire:key="thumb-{{ $img->id }}" wire:click="$set('selectedImage', '{{ $img->url }}')"
                            class="he-pressable aspect-square rounded-[10px] overflow-hidden border-2 cursor-pointer {{ $selectedImage === $img->url ? 'border-hijau' : 'border-[var(--garis)] hover:border-[var(--garis-kuat)]' }}">
                            <img src="{{ $img->url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Info Produk --}}
        <div class="lg:col-span-6 space-y-6 min-w-0">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge tone="netral">{{ $product->category?->name }}</x-ui.badge>
                    @if($product->is_made_to_order)
                        <x-ui.badge tone="terakota">
                            Dibuat sesuai pesanan ({{ $product->production_days ?? 2 }} hari)
                        </x-ui.badge>
                    @else
                        <x-ui.badge tone="sukses">Siap kirim</x-ui.badge>
                    @endif
                </div>

                <h1 class="font-display text-3xl sm:text-4xl font-medium text-teks leading-[1.12]">{{ $product->name }}</h1>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-redup">
                    @if($product->reviews_count > 0)
                        <span class="font-semibold text-terakota he-tabular">★ {{ number_format((float) $product->rating_avg, 1) }} ({{ $product->reviews_count }} ulasan)</span>
                    @else
                        <span>Belum ada ulasan</span>
                    @endif
                    <span>Stok: <strong class="text-teks he-tabular">{{ $product->stock }} {{ $product->unit }}</strong></span>
                </div>
            </div>

            {{-- Harga di atas krem/permukaan memakai --teks (#1C1A15) --}}
            <div class="p-5 rounded-[14px] bg-permukaan border border-[var(--garis)]">
                <p class="font-display he-tabular text-3xl sm:text-4xl font-medium text-teks">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                    <span class="font-sans text-sm font-normal text-redup">per {{ $product->unit }}</span>
                </p>
                <p class="text-xs text-redup mt-1.5 he-tabular">Berat perkiraan: {{ $product->weight_grams }} gram</p>
            </div>

            <p class="text-sm sm:text-base text-teks leading-relaxed whitespace-pre-line">
                {{ $product->description }}
            </p>

            {{-- Pilih Jumlah & Tombol Aksi --}}
            <div class="space-y-4 pt-3 border-t border-[var(--garis)]">
                <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-teks">Jumlah:</span>
                    <div class="inline-flex items-center rounded-[10px] border border-[var(--garis-kuat)] bg-permukaan">
                        <button type="button" wire:click="decrementQty" wire:loading.attr="disabled" wire:target="decrementQty,incrementQty" aria-label="Kurangi jumlah" class="he-pressable min-w-[44px] min-h-[44px] font-medium text-lg text-teks hover:bg-krem rounded-l-[10px] cursor-pointer">−</button>
                        <span class="px-4 py-2 font-semibold text-sm text-teks he-tabular">{{ $quantity }}</span>
                        <button type="button" wire:click="incrementQty" wire:loading.attr="disabled" wire:target="decrementQty,incrementQty" aria-label="Tambah jumlah" class="he-pressable min-w-[44px] min-h-[44px] font-medium text-lg text-teks hover:bg-krem rounded-r-[10px] cursor-pointer">+</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="button" wire:click="addToCart" wire:loading.attr="disabled" wire:target="addToCart" @disabled($product->stock < 1)
                        class="he-btn he-btn-primary w-full">
                        @if($product->stock > 0)
                            <span wire:loading.remove wire:target="addToCart">Tambah ke keranjang</span>
                            <span wire:loading.inline wire:target="addToCart">Menambahkan…</span>
                        @else
                            Stok habis
                        @endif
                    </button>

                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" rel="noopener noreferrer"
                       class="he-btn he-btn-outline w-full text-center">
                        Pesan via WhatsApp
                    </a>
                </div>
            </div>

            {{-- Kartu Info Toko --}}
            <div class="rounded-[14px] bg-permukaan border border-[var(--garis)] p-5 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-xs text-redup mb-0.5">Dijual oleh</p>
                    <a href="{{ route('shops.show', $product->shop->slug) }}" class="font-display text-lg font-medium text-teks hover:text-terakota transition-colors">
                        {{ $product->shop->name }}
                    </a>
                    <p class="text-xs text-redup">{{ $product->shop->village_name }}</p>
                </div>
                <a href="{{ route('shops.show', $product->shop->slug) }}" class="he-btn he-btn-outline shrink-0">
                    Kunjungi toko
                </a>
            </div>
        </div>
    </div>

    {{-- Ulasan Pembeli --}}
    <section class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-6 sm:p-8 space-y-5">
        <h2 class="font-display text-2xl font-medium text-teks">Ulasan pembeli <span class="he-tabular text-redup">({{ $product->reviews->count() }})</span></h2>
        @forelse($product->reviews as $review)
            <div class="border-t border-[var(--garis)] pt-4 first:border-t-0 first:pt-0">
                <div class="flex items-center justify-between gap-2">
                    <p class="font-semibold text-sm text-teks">{{ $review->user?->name ?? 'Pembeli' }}</p>
                    <span class="text-xs font-semibold text-terakota he-tabular">{{ str_repeat('★', $review->rating) }} ({{ $review->rating }}/5)</span>
                </div>
                <p class="text-sm text-teks mt-1.5 leading-relaxed">{{ $review->comment }}</p>
                <p class="text-xs text-redup mt-1">{{ $review->created_at->translatedFormat('d M Y') }}</p>
            </div>
        @empty
            <p class="text-sm text-redup">Belum ada ulasan untuk produk ini.</p>
        @endforelse
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="space-y-5">
            <h2 class="font-display text-2xl sm:text-3xl font-medium text-teks">Produk serupa</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-5">
                @foreach($relatedProducts as $rel)
                    <x-product-card wire:key="related-product-{{ $rel->id }}" :product="$rel" />
                @endforeach
            </div>
        </section>
    @endif
</div>
