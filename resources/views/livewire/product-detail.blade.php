<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-10">
    <nav class="text-xs font-semibold text-[#6F4E37] flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-[#2E6F40]">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog') }}" class="hover:text-[#2E6F40]">Katalog</a>
        <span>/</span>
        <span class="text-[#3A2518] truncate">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Galeri Foto --}}
        <div class="lg:col-span-6 space-y-3">
            <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-[#F2E9DC] border border-[#E5D3B8]">
                <img src="{{ $selectedImage }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>

            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-2.5">
                    @foreach($product->images as $img)
                        <button type="button" wire:click="$set('selectedImage', '{{ $img->url }}')"
                            class="aspect-square rounded-xl overflow-hidden border-2 transition {{ $selectedImage === $img->url ? 'border-[#2E6F40]' : 'border-[#E5D3B8]' }}">
                            <img src="{{ $img->url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Info Produk --}}
        <div class="lg:col-span-6 space-y-5">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#F2E9DC] text-[#533825]">
                        {{ $product->category?->name }}
                    </span>
                    @if($product->is_made_to_order)
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900">
                            Dibuat Sesuai Pesanan &middot; Estimasi {{ $product->production_days ?? 2 }} hari
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#EFF7F1] text-[#1B4326]">
                            Ready Stock (Siap Kirim)
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#3A2518]">{{ $product->name }}</h1>

                <div class="flex items-center gap-4 text-sm text-[#6F4E37]">
                    @if($product->reviews_count > 0)
                        <span class="font-bold text-amber-700">★ {{ number_format((float) $product->rating_avg, 1) }} ({{ $product->reviews_count }} ulasan)</span>
                    @else
                        <span>Belum ada ulasan</span>
                    @endif
                    <span>&middot;</span>
                    <span>Stok: <strong class="text-[#3A2518]">{{ $product->stock }} {{ $product->unit }}</strong></span>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-white border border-[#E5D3B8]">
                <p class="text-3xl font-extrabold text-[#2E6F40]">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                    <span class="text-sm font-medium text-[#6F4E37]">/ {{ $product->unit }}</span>
                </p>
                <p class="text-xs text-[#6F4E37] mt-1">Berat perkiraan: {{ $product->weight_grams }} gram</p>
            </div>

            <p class="text-sm sm:text-base text-[#533825] leading-relaxed whitespace-pre-line">
                {{ $product->description }}
            </p>

            {{-- Pilih Jumlah & Tombol Aksi --}}
            <div class="space-y-3 pt-2">
                <div class="flex items-center gap-3">
                    <span class="text-sm font-bold text-[#533825]">Jumlah:</span>
                    <div class="inline-flex items-center rounded-xl border border-[#D3B68D] bg-white">
                        <button type="button" wire:click="decrementQty" class="px-3.5 py-2 font-bold text-lg text-[#533825] hover:bg-[#FAF6F0]">−</button>
                        <span class="px-4 py-2 font-bold text-sm">{{ $quantity }}</span>
                        <button type="button" wire:click="incrementQty" class="px-3.5 py-2 font-bold text-lg text-[#533825] hover:bg-[#FAF6F0]">+</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="button" wire:click="addToCart" @disabled($product->stock < 1)
                        class="w-full py-3.5 px-5 rounded-xl bg-[#2E6F40] hover:bg-[#235732] disabled:opacity-50 text-white font-extrabold text-sm transition shadow-sm">
                        {{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                    </button>

                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" rel="noopener noreferrer"
                       class="w-full py-3.5 px-5 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-600/30 text-emerald-900 font-extrabold text-sm text-center transition">
                        Pesan via WhatsApp
                    </a>
                </div>
            </div>

            {{-- Kartu Info Toko --}}
            <div class="rounded-2xl bg-white border border-[#E5D3B8] p-4 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold text-[#6F4E37]">Dijual oleh UMKM</p>
                    <a href="{{ route('shops.show', $product->shop->slug) }}" class="font-extrabold text-base text-[#3A2518] hover:text-[#2E6F40]">
                        {{ $product->shop->name }}
                    </a>
                    <p class="text-xs text-[#6F4E37]">{{ $product->shop->village_name }}</p>
                </div>
                <a href="{{ route('shops.show', $product->shop->slug) }}" class="px-4 py-2 rounded-xl border border-[#2E6F40] text-[#2E6F40] text-xs font-bold hover:bg-[#EFF7F1]">
                    Kunjungi Toko
                </a>
            </div>
        </div>
    </div>

    {{-- Ulasan Pembeli --}}
    <section class="bg-white rounded-2xl border border-[#E5D3B8] p-6 space-y-4">
        <h2 class="text-xl font-extrabold text-[#3A2518]">Ulasan Pembeli ({{ $product->reviews->count() }})</h2>
        @forelse($product->reviews as $review)
            <div class="border-t border-[#E5D3B8]/60 pt-4 first:border-t-0 first:pt-0">
                <div class="flex items-center justify-between gap-2">
                    <p class="font-bold text-sm text-[#3A2518]">{{ $review->user?->name ?? 'Pembeli' }}</p>
                    <span class="text-xs font-bold text-amber-700">{{ str_repeat('★', $review->rating) }} ({{ $review->rating }}/5)</span>
                </div>
                <p class="text-sm text-[#533825] mt-1">{{ $review->comment }}</p>
                <p class="text-[11px] text-[#6F4E37] mt-1">{{ $review->created_at->translatedFormat('d M Y') }}</p>
            </div>
        @empty
            <p class="text-sm text-[#6F4E37]">Belum ada ulasan untuk produk ini.</p>
        @endforelse
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="space-y-4">
            <h2 class="text-xl font-extrabold text-[#3A2518]">Produk Serupa</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($relatedProducts as $rel)
                    <x-product-card :product="$rel" />
                @endforeach
            </div>
        </section>
    @endif
</div>
