@props([
    'product',
    'quickAdd' => false,
])

<article data-product-card class="he-card group overflow-hidden flex flex-col">
    <div class="relative aspect-[4/5] bg-[#EAE0CC] overflow-hidden">
        <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
            <img
                src="{{ $product->primary_image_url }}"
                alt="{{ $product->name }}"
                loading="lazy"
                decoding="async"
                class="w-full h-full object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.04]"
            >
        </a>

        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 pointer-events-none">
            @if($product->is_made_to_order)
                <x-ui.badge tone="terracotta" class="backdrop-blur-xs bg-[#FBF7EE]/92">
                    Pesan Dulu ({{ $product->production_days ?? 2 }} hari)
                </x-ui.badge>
            @else
                <x-ui.badge tone="cream" class="backdrop-blur-xs">
                    Siap Kirim
                </x-ui.badge>
            @endif
        </div>

        {{-- Hover quick action "Tambah" --}}
        <div class="absolute inset-x-3 bottom-3 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 focus-within:translate-y-0 focus-within:opacity-100 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]">
            @if($quickAdd && $product->stock > 0)
                <button
                    type="button"
                    wire:click="addToCart({{ $product->id }})"
                    class="w-full min-h-[44px] rounded-[10px] bg-[#0E1F16] hover:bg-[#2F5D3A] text-[#F5EEDF] text-xs font-semibold tracking-[0.06em] uppercase transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] hover:scale-[1.03] active:scale-[0.98] cursor-pointer shadow-lg"
                >
                    Tambah
                </button>
            @else
                <a
                    href="{{ route('products.show', $product->slug) }}"
                    class="w-full min-h-[44px] rounded-[10px] bg-[#0E1F16] hover:bg-[#2F5D3A] text-[#F5EEDF] text-xs font-semibold tracking-[0.06em] uppercase transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] hover:scale-[1.03] active:scale-[0.98] shadow-lg inline-flex items-center justify-center"
                >
                    {{ $product->stock > 0 ? 'Lihat Produk' : 'Stok Habis' }}
                </a>
            @endif
        </div>
    </div>

    <div class="p-4 flex-1 flex flex-col gap-2">
        <p class="text-[11px] font-medium text-[#1B1A17]/60 truncate">
            {{ $product->shop?->name }} &middot; {{ $product->shop?->village_name }}
        </p>

        <a href="{{ route('products.show', $product->slug) }}" class="font-display text-lg font-medium leading-snug text-[#1B1A17] line-clamp-2 group-hover:text-[#2F5D3A] transition">
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-2 flex items-baseline justify-between gap-2 border-t border-[rgba(27,26,23,0.1)]">
            <p class="he-tabular text-sm sm:text-base font-semibold text-[#0E1F16] whitespace-nowrap">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-[#1B1A17]/55 shrink-0 whitespace-nowrap">
                / {{ $product->unit }}
            </p>
        </div>
    </div>
</article>
