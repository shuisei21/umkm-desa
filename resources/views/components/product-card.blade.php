@props(['product'])

<article class="group bg-white rounded-2xl border border-[#E5D3B8] overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
    <a href="{{ route('products.show', $product->slug) }}" class="relative block aspect-[4/3] bg-[#F2E9DC] overflow-hidden">
        <img
            src="{{ $product->primary_image_url }}"
            alt="{{ $product->name }}"
            loading="lazy"
            decoding="async"
            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
        >
        <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5">
            @if($product->is_made_to_order)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                    Pesan Dulu ({{ $product->production_days ?? 2 }} hari)
                </span>
            @else
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#EFF7F1] text-[#1B4326] border border-[#2E6F40]/20">
                    Siap Kirim
                </span>
            @endif
        </div>
    </a>

    <div class="p-3.5 sm:p-4 flex-1 flex flex-col">
        <p class="text-[11px] font-semibold text-[#6F4E37] mb-1 truncate">
            {{ $product->shop?->name }} &middot; {{ $product->shop?->village_name }}
        </p>

        <a href="{{ route('products.show', $product->slug) }}" class="font-bold text-sm sm:text-base text-[#3A2518] line-clamp-2 group-hover:text-[#2E6F40] transition">
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-3 flex items-end justify-between gap-2">
            <div>
                <p class="text-base sm:text-lg font-extrabold text-[#2E6F40]">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-[#6F4E37]">
                    per {{ $product->unit }} &middot; Stok {{ $product->stock }}
                </p>
            </div>
            @if($product->reviews_count > 0)
                <span class="inline-flex items-center gap-1 text-xs font-bold text-amber-700 bg-amber-50 px-2 py-1 rounded-lg">
                    ★ {{ number_format((float) $product->rating_avg, 1) }}
                </span>
            @endif
        </div>
    </div>
</article>
