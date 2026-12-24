@props([
    'product',
    'quickAdd' => false,
])

<article data-product-card class="he-card group overflow-hidden flex flex-col min-w-0">
    <a href="{{ route('products.show', $product->slug) }}" class="relative block aspect-[4/5] bg-krem overflow-hidden">
        <img
            src="{{ $product->primary_image_url }}"
            alt="{{ $product->name }}"
            loading="lazy"
            decoding="async"
            class="w-full h-full object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none group-hover:scale-[1.03]"
        >

        <div class="absolute top-2.5 left-2.5 pointer-events-none">
            @if($product->is_made_to_order)
                <x-ui.badge tone="terakota">
                    Pesan dulu ({{ $product->production_days ?? 2 }} hari)
                </x-ui.badge>
            @else
                <x-ui.badge tone="netral" class="bg-permukaan/95">
                    Siap kirim
                </x-ui.badge>
            @endif
        </div>
    </a>

    <div class="p-3.5 sm:p-4 flex-1 flex flex-col gap-2 min-w-0">
        <p class="text-xs text-redup leading-snug">
            {{ $product->shop?->name }}
        </p>

        <a href="{{ route('products.show', $product->slug) }}" class="font-display text-[15px] sm:text-base font-medium leading-snug text-teks hover:text-terakota transition-colors">
            {{ $product->name }}
        </a>

        {{-- Harga di atas krem/permukaan memakai --teks (#1C1A15) agar sangat terbaca --}}
        <div class="mt-auto pt-2 flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5 border-t border-[var(--garis)]">
            <p class="he-tabular text-sm sm:text-base font-semibold text-teks whitespace-nowrap">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>
            <p class="text-xs text-redup whitespace-nowrap">
                per {{ $product->unit }}
            </p>
        </div>

        <div class="pt-1.5">
            @if($quickAdd && $product->stock > 0)
                <button
                    type="button"
                    wire:click="addToCart({{ $product->id }})"
                    class="he-btn he-btn-primary w-full text-sm"
                >
                    Tambah ke keranjang
                </button>
            @else
                <a
                    href="{{ route('products.show', $product->slug) }}"
                    class="he-btn he-btn-outline w-full text-sm"
                >
                    {{ $product->stock > 0 ? 'Lihat produk' : 'Stok habis' }}
                </a>
            @endif
        </div>
    </div>
</article>
