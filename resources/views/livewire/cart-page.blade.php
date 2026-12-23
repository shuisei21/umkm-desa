<div class="max-w-5xl mx-auto px-4 sm:px-6 pt-28 pb-16 space-y-8">
    <div class="border-b border-[rgba(27,26,23,.12)] pb-5">
        <p class="he-eyebrow text-[#2F5D3A] mb-2">Ringkasan Belanja</p>
        <h1 class="font-display text-3xl sm:text-4xl font-medium text-[#1B1A17]">Keranjang Belanja</h1>
        <p class="text-sm text-[#1B1A17]/70 mt-1.5">Pesanan diproses per toko UMKM agar pengiriman &amp; pengambilan lebih mudah.</p>
    </div>

    @forelse($groupedItems as $shopId => $items)
        @php
            $shop = $items->first()->shop;
            $shopSubtotal = $items->sum(fn ($i) => $i->product->price * $i->quantity);
        @endphp
        <section class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] overflow-hidden" style="box-shadow: var(--he-shadow-soft);">
            <div class="px-5 py-4 bg-[#F5EEDF] border-b border-[rgba(27,26,23,.12)] flex items-center justify-between">
                <div>
                    <a href="{{ route('shops.show', $shop->slug) }}" class="font-display text-lg font-medium text-[#1B1A17] hover:text-[#2F5D3A] transition-colors">
                        {{ $shop->name }}
                    </a>
                    <p class="text-xs text-[#1B1A17]/65">{{ $shop->village_name }}</p>
                </div>
                <span class="text-xs font-semibold text-[#2F5D3A] he-tabular">{{ $items->count() }} produk</span>
            </div>

            <div class="divide-y divide-[rgba(27,26,23,.10)]">
                @foreach($items as $item)
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" loading="lazy"
                                 class="w-16 h-20 rounded-[10px] object-cover bg-[#EAE0CC] border border-[rgba(27,26,23,.12)] shrink-0">
                            <div>
                                <a href="{{ route('products.show', $item->product->slug) }}" class="font-semibold text-sm sm:text-base text-[#1B1A17] hover:text-[#2F5D3A] transition-colors">
                                    {{ $item->product->name }}
                                </a>
                                <p class="text-xs text-[#1B1A17]/65 he-tabular mt-0.5">
                                    Rp {{ number_format($item->product->price, 0, ',', '.') }} / {{ $item->product->unit }}
                                    &middot; Stok {{ $item->product->stock }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4">
                            <div class="inline-flex items-center rounded-[10px] border border-[rgba(27,26,23,.16)] bg-[#F5EEDF]/50">
                                <button type="button" wire:click="decrement({{ $item->id }}, {{ $item->quantity }})" class="min-w-[40px] min-h-[40px] font-medium hover:bg-[#F5EEDF] rounded-l-[10px]">−</button>
                                <span class="px-3 py-1.5 text-sm font-semibold he-tabular">{{ $item->quantity }}</span>
                                <button type="button" wire:click="increment({{ $item->id }}, {{ $item->quantity }})" class="min-w-[40px] min-h-[40px] font-medium hover:bg-[#F5EEDF] rounded-r-[10px]">+</button>
                            </div>

                            <p class="font-semibold text-sm sm:text-base text-[#0E1F16] min-w-[100px] text-right he-tabular whitespace-nowrap">
                                Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                            </p>

                            <button type="button" wire:click="remove({{ $item->id }})" class="text-xs font-semibold text-[#B5532F] hover:underline min-h-[44px] px-1">
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-5 py-4 bg-[#F5EEDF]/70 border-t border-[rgba(27,26,23,.12)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="text-xs text-[#1B1A17]/65">Subtotal Toko</p>
                    <p class="font-display text-2xl font-medium text-[#0E1F16] he-tabular">Rp {{ number_format($shopSubtotal, 0, ',', '.') }}</p>
                </div>
                @auth
                    <a href="{{ route('checkout.show', $shop->id) }}" class="he-btn he-btn-forest">
                        Lanjut Checkout Toko Ini &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="he-btn he-btn-forest">
                        Masuk untuk Checkout &rarr;
                    </a>
                @endauth
            </div>
        </section>
    @empty
        <div class="bg-[#FBF7EE] rounded-[14px] border border-[rgba(27,26,23,.12)] p-12 text-center space-y-3">
            <p class="font-display text-2xl text-[#1B1A17]">Keranjang belanja Anda masih kosong.</p>
            <p class="text-sm text-[#1B1A17]/70">Yuk, dukung pelaku usaha desa dengan berbelanja produk lokal!</p>
            <a href="{{ route('catalog') }}" class="he-btn he-btn-forest mt-2">
                Lihat Katalog Produk
            </a>
        </div>
    @endforelse
</div>
