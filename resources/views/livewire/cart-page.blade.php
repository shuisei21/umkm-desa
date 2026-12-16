<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#3A2518]">Keranjang Belanja</h1>
        <p class="text-sm text-[#6F4E37] mt-1">Pesanan diproses per toko UMKM agar pengiriman &amp; pengambilan lebih mudah.</p>
    </div>

    @forelse($groupedItems as $shopId => $items)
        @php
            $shop = $items->first()->shop;
            $shopSubtotal = $items->sum(fn ($i) => $i->product->price * $i->quantity);
        @endphp
        <section class="bg-white rounded-2xl border border-[#E5D3B8] overflow-hidden shadow-xs">
            <div class="px-5 py-4 bg-[#FAF6F0] border-b border-[#E5D3B8] flex items-center justify-between">
                <div>
                    <a href="{{ route('shops.show', $shop->slug) }}" class="font-extrabold text-base text-[#3A2518] hover:text-[#2E6F40]">
                        {{ $shop->name }}
                    </a>
                    <p class="text-xs text-[#6F4E37]">{{ $shop->village_name }}</p>
                </div>
                <span class="text-xs font-bold text-[#2E6F40]">{{ $items->count() }} produk</span>
            </div>

            <div class="divide-y divide-[#E5D3B8]/60">
                @foreach($items as $item)
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" loading="lazy"
                                 class="w-16 h-16 rounded-xl object-cover bg-[#F2E9DC] border border-[#E5D3B8]">
                            <div>
                                <a href="{{ route('products.show', $item->product->slug) }}" class="font-bold text-sm sm:text-base text-[#3A2518] hover:text-[#2E6F40]">
                                    {{ $item->product->name }}
                                </a>
                                <p class="text-xs text-[#6F4E37]">
                                    Rp {{ number_format($item->product->price, 0, ',', '.') }} / {{ $item->product->unit }}
                                    &middot; Stok {{ $item->product->stock }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4">
                            <div class="inline-flex items-center rounded-xl border border-[#D3B68D]">
                                <button type="button" wire:click="decrement({{ $item->id }}, {{ $item->quantity }})" class="px-3 py-1.5 font-bold hover:bg-[#FAF6F0]">−</button>
                                <span class="px-3 py-1.5 text-sm font-bold">{{ $item->quantity }}</span>
                                <button type="button" wire:click="increment({{ $item->id }}, {{ $item->quantity }})" class="px-3 py-1.5 font-bold hover:bg-[#FAF6F0]">+</button>
                            </div>

                            <p class="font-extrabold text-sm sm:text-base text-[#2E6F40] min-w-[100px] text-right">
                                Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                            </p>

                            <button type="button" wire:click="remove({{ $item->id }})" class="text-xs font-bold text-red-600 hover:underline">
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-5 py-4 bg-[#FAF6F0]/70 border-t border-[#E5D3B8] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="text-xs text-[#6F4E37]">Subtotal Toko</p>
                    <p class="text-lg font-extrabold text-[#2E6F40]">Rp {{ number_format($shopSubtotal, 0, ',', '.') }}</p>
                </div>
                @auth
                    <a href="{{ route('checkout.show', $shop->id) }}"
                       class="px-6 py-3 rounded-xl bg-[#2E6F40] hover:bg-[#235732] text-white font-extrabold text-sm text-center transition">
                        Lanjut Checkout Toko Ini &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 rounded-xl bg-[#2E6F40] hover:bg-[#235732] text-white font-extrabold text-sm text-center transition">
                        Masuk untuk Checkout &rarr;
                    </a>
                @endauth
            </div>
        </section>
    @empty
        <div class="bg-white rounded-2xl border border-[#E5D3B8] p-10 text-center space-y-3">
            <p class="font-bold text-lg text-[#3A2518]">Keranjang belanja Anda masih kosong.</p>
            <p class="text-sm text-[#6F4E37]">Yuk, dukung pelaku usaha desa dengan berbelanja produk lokal!</p>
            <a href="{{ route('catalog') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-[#2E6F40] text-white font-bold text-sm">
                Lihat Katalog Produk
            </a>
        </div>
    @endforelse
</div>
