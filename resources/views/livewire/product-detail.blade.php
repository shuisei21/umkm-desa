<div class="max-w-6xl mx-auto px-4 sm:px-6 pt-28 pb-16 space-y-12">
    <nav class="text-xs font-medium text-[#1B1A17]/60 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-[#2F5D3A] transition-colors">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog') }}" class="hover:text-[#2F5D3A] transition-colors">Katalog</a>
        <span>/</span>
        <span class="text-[#1B1A17] truncate">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
        {{-- Galeri Foto --}}
        <div class="lg:col-span-6 space-y-3">
            <div class="aspect-[4/5] rounded-[14px] overflow-hidden bg-[#EAE0CC] border border-[rgba(27,26,23,.12)]">
                <img src="{{ $selectedImage }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>

            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-2.5">
                    @foreach($product->images as $img)
                        <button type="button" wire:click="$set('selectedImage', '{{ $img->url }}')"
                            class="aspect-square rounded-[10px] overflow-hidden border-2 transition {{ $selectedImage === $img->url ? 'border-[#2F5D3A]' : 'border-[rgba(27,26,23,.12)]' }}">
                            <img src="{{ $img->url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Info Produk --}}
        <div class="lg:col-span-6 space-y-6">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-[#FBF7EE] border border-[rgba(27,26,23,.12)] text-[#1B1A17]">
                        {{ $product->category?->name }}
                    </span>
                    @if($product->is_made_to_order)
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-[#D9A441]/20 text-[#1B1A17] border border-[#D9A441]/40">
                            Dibuat Sesuai Pesanan &middot; Estimasi {{ $product->production_days ?? 2 }} hari
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-[#2F5D3A]/12 text-[#2F5D3A]">
                            Ready Stock (Siap Kirim)
                        </span>
                    @endif
                </div>

                <h1 class="font-display text-3xl sm:text-4xl font-medium text-[#1B1A17] leading-[1.12]">{{ $product->name }}</h1>

                <div class="flex items-center gap-4 text-sm text-[#1B1A17]/70">
                    @if($product->reviews_count > 0)
                        <span class="font-semibold text-[#B5532F] he-tabular">★ {{ number_format((float) $product->rating_avg, 1) }} ({{ $product->reviews_count }} ulasan)</span>
                    @else
                        <span>Belum ada ulasan</span>
                    @endif
                    <span>&middot;</span>
                    <span>Stok: <strong class="text-[#1B1A17] he-tabular">{{ $product->stock }} {{ $product->unit }}</strong></span>
                </div>
            </div>

            <div class="p-5 rounded-[14px] bg-[#FBF7EE] border border-[rgba(27,26,23,.12)]">
                <p class="font-display he-tabular text-3xl sm:text-4xl font-medium text-[#0E1F16]">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                    <span class="font-sans text-sm font-normal text-[#1B1A17]/65">/ {{ $product->unit }}</span>
                </p>
                <p class="text-xs text-[#1B1A17]/60 mt-1.5 he-tabular">Berat perkiraan: {{ $product->weight_grams }} gram</p>
            </div>

            <p class="text-sm sm:text-base text-[#1B1A17]/80 leading-relaxed whitespace-pre-line">
                {{ $product->description }}
            </p>

            {{-- Pilih Jumlah & Tombol Aksi --}}
            <div class="space-y-4 pt-2 border-t border-[rgba(27,26,23,.12)]">
                <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-[#1B1A17]">Jumlah:</span>
                    <div class="inline-flex items-center rounded-[10px] border border-[rgba(27,26,23,.16)] bg-[#FBF7EE]">
                        <button type="button" wire:click="decrementQty" class="min-w-[44px] min-h-[44px] font-medium text-lg text-[#1B1A17] hover:bg-[#F5EEDF] rounded-l-[10px]">−</button>
                        <span class="px-4 py-2 font-semibold text-sm he-tabular">{{ $quantity }}</span>
                        <button type="button" wire:click="incrementQty" class="min-w-[44px] min-h-[44px] font-medium text-lg text-[#1B1A17] hover:bg-[#F5EEDF] rounded-r-[10px]">+</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="button" wire:click="addToCart" @disabled($product->stock < 1)
                        class="he-btn he-btn-forest w-full disabled:opacity-50">
                        {{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                    </button>

                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" rel="noopener noreferrer"
                       class="he-btn he-btn-outline-dark w-full text-center">
                        Pesan via WhatsApp
                    </a>
                </div>
            </div>

            {{-- Kartu Info Toko --}}
            <div class="rounded-[14px] bg-[#FBF7EE] border border-[rgba(27,26,23,.12)] p-5 flex items-center justify-between gap-4">
                <div>
                    <p class="he-eyebrow text-[#1B1A17]/55 mb-1">Dijual oleh UMKM</p>
                    <a href="{{ route('shops.show', $product->shop->slug) }}" class="font-display text-lg font-medium text-[#1B1A17] hover:text-[#2F5D3A] transition-colors">
                        {{ $product->shop->name }}
                    </a>
                    <p class="text-xs text-[#1B1A17]/65">{{ $product->shop->village_name }}</p>
                </div>
                <a href="{{ route('shops.show', $product->shop->slug) }}" class="he-btn he-btn-outline-dark shrink-0">
                    Kunjungi Toko
                </a>
            </div>
        </div>
    </div>

    {{-- Ulasan Pembeli --}}
    <section class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-6 sm:p-8 space-y-5">
        <h2 class="font-display text-2xl font-medium text-[#1B1A17]">Ulasan Pembeli <span class="he-tabular text-[#1B1A17]/55">({{ $product->reviews->count() }})</span></h2>
        @forelse($product->reviews as $review)
            <div class="border-t border-[rgba(27,26,23,.10)] pt-4 first:border-t-0 first:pt-0">
                <div class="flex items-center justify-between gap-2">
                    <p class="font-semibold text-sm text-[#1B1A17]">{{ $review->user?->name ?? 'Pembeli' }}</p>
                    <span class="text-xs font-semibold text-[#B5532F] he-tabular">{{ str_repeat('★', $review->rating) }} ({{ $review->rating }}/5)</span>
                </div>
                <p class="text-sm text-[#1B1A17]/80 mt-1.5 leading-relaxed">{{ $review->comment }}</p>
                <p class="text-[11px] text-[#1B1A17]/55 mt-1">{{ $review->created_at->translatedFormat('d M Y') }}</p>
            </div>
        @empty
            <p class="text-sm text-[#1B1A17]/65">Belum ada ulasan untuk produk ini.</p>
        @endforelse
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="space-y-5">
            <h2 class="font-display text-2xl sm:text-3xl font-medium text-[#1B1A17]">Produk Serupa</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                @foreach($relatedProducts as $rel)
                    <x-product-card :product="$rel" />
                @endforeach
            </div>
        </section>
    @endif
</div>
