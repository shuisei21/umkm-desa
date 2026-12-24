@props([
    'product',
    'quickAdd' => false,
])

<article data-product-card class="he-card group overflow-hidden flex flex-col min-w-0">
    <a href="{{ route('products.show', $product->slug) }}" class="relative block aspect-[4/5] bg-[#EAE0CC] overflow-hidden">
        <img
            src="{{ $product->primary_image_url }}"
            alt="{{ $product->name }}"
            loading="lazy"
            decoding="async"
            class="w-full h-full object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.03]"
        >

        <div class="absolute top-2.5 left-2.5 pointer-events-none">
            @if($product->is_made_to_order)
                <x-ui.badge tone="terracotta" class="bg-[#FBF7EE]/95">
                    Pesan dulu ({{ $product->production_days ?? 2 }} hari)
                </x-ui.badge>
            @else
                <x-ui.badge tone="cream" class="bg-[#FBF7EE]/95">
                    Siap kirim
                </x-ui.badge>
            @endif
        </div>
    </a>

    <div class="p-3.5 sm:p-4 flex-1 flex flex-col gap-2 min-w-0">
        <p class="text-xs text-[#1B1A17]/70 leading-snug">
            {{ $product->shop?->name }}
        </p>

        <a href="{{ route('products.show', $product->slug) }}" class="font-display text-[15px] sm:text-base font-medium leading-snug text-[#1B1A17] hover:text-[#2F5D3A] transition-colors">
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-2 flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5 border-t border-[rgba(27,26,23,0.1)]">
            <p class="he-tabular text-sm sm:text-base font-semibold text-[#0E1F16] whitespace-nowrap">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>
            <p class="text-xs text-[#1B1A17]/65 whitespace-nowrap">
                per {{ $product->unit }}
            </p>
        </div>

        <div class="pt-1.5">
            @if($quickAdd && $product->stock > 0)
                <button
                    type="button"
                    wire:click="addToCart({{ $product->id }})"
                    class="w-full min-h-[44px] rounded-[10px] bg-[#0E1F16] hover:bg-[#2F5D3A] active:scale-[0.99] text-[#F5EEDF] text-sm font-semibold transition-colors duration-200 cursor-pointer"
                >
                    Tambah ke keranjang
                </button>
            @else
                <a
                    href="{{ route('products.show', $product->slug) }}"
                    class="w-full min-h-[44px] rounded-[10px] border border-[rgba(27,26,23,0.22)] hover:border-[#0E1F16] text-[#0E1F16] text-sm font-semibold transition-colors duration-200 inline-flex items-center justify-center"
                >
                    {{ $product->stock > 0 ? 'Lihat produk' : 'Stok habis' }}
                </a>
            @endif
        </div>
    </div>
</article>
