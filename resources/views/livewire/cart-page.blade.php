<div class="max-w-5xl mx-auto px-4 sm:px-8 pt-8 sm:pt-12 pb-16 space-y-8">
    <div class="border-b border-[var(--garis)] pb-5">
        <h1 class="font-display text-3xl sm:text-4xl font-medium text-teks">Keranjang belanja</h1>
        <p class="text-sm sm:text-[15px] text-redup mt-1.5">Pesanan diproses per toko UMKM agar pengiriman dan pengambilan lebih mudah.</p>
    </div>

    @forelse($groupedItems as $shopId => $items)
        @php
            $shop = $items->first()->shop;
            $shopSubtotal = $items->sum(fn ($i) => $i->product->price * $i->quantity);
        @endphp
        <section wire:key="cart-shop-{{ $shopId }}" class="bg-permukaan rounded-[14px] border border-[var(--garis)] overflow-hidden" style="box-shadow: var(--bayangan-kartu);">
            <div class="px-5 py-4 bg-krem border-b border-[var(--garis)] flex items-center justify-between gap-3">
                <div>
                    <a href="{{ route('shops.show', $shop->slug) }}" class="font-display text-lg font-medium text-teks hover:text-terakota transition-colors">
                        {{ $shop->name }}
                    </a>
                    <p class="text-xs text-redup">{{ $shop->village_name }}</p>
                </div>
                <span class="text-xs font-semibold text-hijau he-tabular">{{ $items->count() }} produk</span>
            </div>

            <div class="divide-y divide-[var(--garis)]">
                @foreach($items as $item)
                    <div
                        wire:key="cart-item-{{ $item->id }}"
                        wire:loading.class="opacity-60"
                        wire:target="decrement({{ $item->id }}, {{ $item->quantity }}),increment({{ $item->id }}, {{ $item->quantity }}),remove({{ $item->id }})"
                        class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-opacity duration-[var(--dur-fast)]"
                    >
                        <div class="flex items-center gap-4 min-w-0">
                            <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" loading="lazy"
                                 class="w-16 h-20 rounded-[10px] object-cover bg-krem border border-[var(--garis)] shrink-0">
                            <div class="min-w-0">
                                <a href="{{ route('products.show', $item->product->slug) }}" class="font-semibold text-sm sm:text-base text-teks hover:text-terakota transition-colors">
                                    {{ $item->product->name }}
                                </a>
                                <p class="text-xs text-redup he-tabular mt-0.5">
                                    Rp {{ number_format($item->product->price, 0, ',', '.') }} per {{ $item->product->unit }} (stok {{ $item->product->stock }})
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4">
                            <div class="inline-flex items-center rounded-[10px] border border-[var(--garis-kuat)] bg-krem">
                                <button type="button" wire:click="decrement({{ $item->id }}, {{ $item->quantity }})" wire:loading.attr="disabled" wire:target="decrement({{ $item->id }}, {{ $item->quantity }}),increment({{ $item->id }}, {{ $item->quantity }})" aria-label="Kurangi jumlah {{ $item->product->name }}" class="he-pressable min-w-[44px] min-h-[44px] font-medium text-teks hover:bg-permukaan rounded-l-[10px] cursor-pointer">−</button>
                                <span class="px-3 py-1.5 text-sm font-semibold text-teks he-tabular">{{ $item->quantity }}</span>
                                <button type="button" wire:click="increment({{ $item->id }}, {{ $item->quantity }})" wire:loading.attr="disabled" wire:target="decrement({{ $item->id }}, {{ $item->quantity }}),increment({{ $item->id }}, {{ $item->quantity }})" aria-label="Tambah jumlah {{ $item->product->name }}" class="he-pressable min-w-[44px] min-h-[44px] font-medium text-teks hover:bg-permukaan rounded-r-[10px] cursor-pointer">+</button>
                            </div>

                            <p class="font-semibold text-sm sm:text-base text-teks min-w-[100px] text-right he-tabular whitespace-nowrap">
                                Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                            </p>

                            <button type="button" wire:click="remove({{ $item->id }})" wire:loading.attr="disabled" wire:target="remove({{ $item->id }})" class="he-pressable text-xs font-semibold text-terakota hover:underline min-h-[44px] px-1 cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-5 py-4 bg-krem/75 border-t border-[var(--garis)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="text-xs text-redup">Subtotal toko</p>
                    <p class="font-display text-2xl font-medium text-teks he-tabular">Rp {{ number_format($shopSubtotal, 0, ',', '.') }}</p>
                </div>
                @auth
                    <a href="{{ route('checkout.show', $shop->id) }}" class="he-btn he-btn-primary">
                        Lanjut checkout
                    </a>
                @else
                    <a href="{{ route('login') }}" class="he-btn he-btn-primary">
                        Masuk untuk checkout
                    </a>
                @endauth
            </div>
        </section>
    @empty
        <div class="bg-permukaan rounded-[14px] border border-[var(--garis)] p-12 text-center space-y-3">
            <p class="font-display text-2xl text-teks">Keranjang belanja Anda masih kosong.</p>
            <p class="text-sm text-redup">Dukung pelaku usaha desa dengan berbelanja produk lokal.</p>
            <a href="{{ route('catalog') }}" class="he-btn he-btn-primary mt-2">
                Lihat katalog produk
            </a>
        </div>
    @endforelse
</div>
